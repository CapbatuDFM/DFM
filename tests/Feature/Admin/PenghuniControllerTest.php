<?php

namespace Tests\Feature\Admin;

use App\Enums\Role;
use App\Enums\StatusKamar;
use App\Enums\StatusSewa;
use App\Enums\StatusTagihan;
use App\Models\Kamar;
use App\Models\Penghuni;
use App\Models\Sewa;
use App\Models\TipeKamar;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PenghuniControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $penjaga;

    protected function setUp(): void
    {
        parent::setUp();

        $this->penjaga = User::factory()->penjaga()->create();
    }

    public function test_index_shows_active_residents_with_contract_end(): void
    {
        $sewa = Sewa::factory()->create(['tanggal_berakhir' => now()->addDays(3)]);

        $this->actingAs($this->penjaga)
            ->get(route('admin.penghuni.index'))
            ->assertOk()
            ->assertSee($sewa->penghuni->user->nama)
            ->assertSee('3 hari lagi');
    }

    public function test_nik_is_stored_encrypted_and_masked_in_resident_list(): void
    {
        $sewa = Sewa::factory()->create(['penghuni_id' => Penghuni::factory()->create(['nik' => '3273011204990011'])]);

        $mentah = DB::table('penghuni')->where('id', $sewa->penghuni_id)->value('nik');
        $this->assertNotSame('3273011204990011', $mentah);
        $this->assertStringNotContainsString('3273011204990011', $mentah);
        $this->assertSame('3273011204990011', $sewa->penghuni->refresh()->nik);
        $this->assertSame('3273********0011', $sewa->penghuni->nikTersamar());

        $this->actingAs($this->penjaga)
            ->get(route('admin.penghuni.index'))
            ->assertOk()
            ->assertSee('NIK 3273********0011')
            ->assertDontSee('3273011204990011');

        $this->actingAs($this->penjaga)
            ->get(route('admin.penghuni.index', ['tab' => 'riwayat']))
            ->assertOk();
    }

    public function test_masked_nik_is_null_when_empty(): void
    {
        $this->assertNull(Penghuni::factory()->make(['nik' => null])->nikTersamar());
    }

    public function test_adding_resident_creates_portal_account_lease_and_first_bill(): void
    {
        $kamar = Kamar::factory()->create([
            'kode_kamar' => '204',
            'tipe_kamar_id' => TipeKamar::factory()->create(['harga_bulanan' => 2500000])->id,
        ]);

        $response = $this->actingAs($this->penjaga)->post(route('admin.penghuni.store'), [
            'nama' => 'Nadia Safitri',
            'no_hp' => '0812-6670-3381',
            'email' => 'Nadia@Contoh.id',
            'kamar_id' => $kamar->id,
            'tanggal_masuk' => today()->toDateString(),
            'lama_bulan' => 12,
        ]);

        $user = User::query()->where('no_hp', '081266703381')->firstOrFail();
        $response->assertRedirect(route('admin.penghuni.show', $user->penghuni));

        $this->assertSame(Role::Penyewa, $user->role);
        $this->assertSame('nadia@contoh.id', $user->email);
        $this->assertTrue($user->wajib_ganti_sandi);
        $this->assertTrue(Hash::check(session('akunBaru')['sandi'], $user->password));

        $sewa = $user->penghuni->sewaAktif;
        $this->assertSame('2500000.00', $sewa->harga_sewa);
        $this->assertTrue($sewa->tanggal_berakhir->isSameDay(today()->addYear()->subDay()));
        $this->assertSame(StatusKamar::Terisi, $kamar->refresh()->status);
        $this->assertSame(StatusTagihan::BelumBayar, $sewa->tagihan()->sole()->status);
    }

    public function test_resident_cannot_be_added_to_occupied_room(): void
    {
        $sewa = Sewa::factory()->create();

        $this->actingAs($this->penjaga)
            ->post(route('admin.penghuni.store'), [
                'nama' => 'Orang Baru', 'no_hp' => '081299990000', 'kamar_id' => $sewa->kamar_id,
                'tanggal_masuk' => today()->toDateString(), 'lama_bulan' => 12,
            ])
            ->assertSessionHasErrors(['kamar_id' => "Kamar {$sewa->kamar->kode_kamar} tidak kosong."]);

        $this->assertDatabaseMissing('users', ['no_hp' => '081299990000']);
    }

    public function test_phone_number_already_used_is_rejected(): void
    {
        User::factory()->penyewa()->create(['no_hp' => '081233011043']);

        $this->actingAs($this->penjaga)
            ->post(route('admin.penghuni.store'), [
                'nama' => 'Dobel', 'no_hp' => '+62 812-3301-1043', 'kamar_id' => Kamar::factory()->create()->id,
                'tanggal_masuk' => today()->toDateString(), 'lama_bulan' => 12,
            ])
            ->assertSessionHasErrors(['no_hp' => 'No. HP ini sudah dipakai akun lain.']);
    }

    public function test_checking_out_closes_lease_frees_room_and_disables_portal_account(): void
    {
        $manager = User::factory()->manager()->create();
        $sewa = Sewa::factory()->create();

        $this->actingAs($this->penjaga)
            ->post(route('admin.penghuni.keluar', $sewa->penghuni), ['tanggal_keluar' => today()->toDateString()])
            ->assertRedirect(route('admin.penghuni.index'));

        $sewa->refresh();
        $this->assertSame(StatusSewa::Selesai, $sewa->status);
        $this->assertTrue($sewa->tanggal_keluar->isToday());
        $this->assertSame(StatusKamar::Kosong, $sewa->kamar->status);
        $this->assertFalse($sewa->penghuni->user->status_aktif);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $manager->id, 'judul' => "Kamar {$sewa->kamar->kode_kamar} kosong"]);
    }

    public function test_reset_password_issues_temporary_password_that_must_be_changed(): void
    {
        $sewa = Sewa::factory()->create();
        $penyewa = $sewa->penghuni->user;

        $this->actingAs($this->penjaga)
            ->post(route('admin.penghuni.reset-sandi', $sewa->penghuni))
            ->assertSessionHas('akunBaru');

        $penyewa->refresh();
        $this->assertTrue($penyewa->wajib_ganti_sandi);
        $this->assertTrue(Hash::check(session('akunBaru')['sandi'], $penyewa->password));
    }

    public function test_updating_resident_extends_contract(): void
    {
        $sewa = Sewa::factory()->create();
        $penghuni = $sewa->penghuni;

        $this->actingAs($this->penjaga)
            ->put(route('admin.penghuni.update', $penghuni), [
                'nama' => 'Nama Baru', 'no_hp' => $penghuni->user->no_hp,
                'tanggal_berakhir' => now()->addYear()->toDateString(),
            ])
            ->assertSessionHas('sukses');

        $this->assertSame('Nama Baru', $penghuni->user->refresh()->nama);
        $this->assertTrue($sewa->refresh()->tanggal_berakhir->isSameDay(now()->addYear()));
    }
}
