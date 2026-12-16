<?php

namespace Tests\Feature\Admin;

use App\Enums\JenisTransaksi;
use App\Models\Barang;
use App\Models\User;
use App\Notifications\StokMenipis;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class InventarisControllerTest extends TestCase
{
    use RefreshDatabase;

    private User $penjaga;

    protected function setUp(): void
    {
        parent::setUp();

        $this->penjaga = User::factory()->penjaga()->create();
    }

    public function test_index_lists_items_and_warns_about_low_stock(): void
    {
        Barang::factory()->create(['nama_barang' => 'Gas LPG 3 kg', 'stok' => 2, 'stok_minimum' => 3]);
        Barang::factory()->create(['nama_barang' => 'Tisu toilet', 'stok' => 14, 'stok_minimum' => 10]);

        $this->actingAs($this->penjaga)
            ->get(route('admin.inventaris.index'))
            ->assertOk()
            ->assertSee('Tisu toilet')
            ->assertSeeInOrder(['1 barang', 'di bawah stok minimum', 'Gas LPG 3 kg']);
    }

    public function test_barang_keluar_reduces_stock_and_records_mutation(): void
    {
        $barang = Barang::factory()->create(['stok' => 10, 'stok_minimum' => 3]);

        $this->actingAs($this->penjaga)
            ->post(route('admin.inventaris.transaksi', $barang), [
                'jenis' => 'keluar', 'jumlah' => 4, 'tanggal' => today()->toDateString(), 'keterangan' => 'dapur bersama',
            ])
            ->assertRedirect()
            ->assertSessionHas('sukses');

        $this->assertSame(6, $barang->refresh()->stok);
        $this->assertDatabaseHas('transaksi_barang', [
            'barang_id' => $barang->id, 'jenis' => 'keluar', 'jumlah' => 4, 'dicatat_oleh' => $this->penjaga->id,
        ]);
    }

    public function test_barang_masuk_increases_stock(): void
    {
        $barang = Barang::factory()->create(['stok' => 1]);

        $this->actingAs($this->penjaga)->post(route('admin.inventaris.transaksi', $barang), [
            'jenis' => 'masuk', 'jumlah' => 12, 'tanggal' => today()->toDateString(),
        ]);

        $this->assertSame(13, $barang->refresh()->stok);
    }

    public function test_barang_keluar_more_than_stock_is_rejected(): void
    {
        $barang = Barang::factory()->create(['nama_barang' => 'Gas LPG 3 kg', 'satuan' => 'tabung', 'stok' => 2]);

        $this->actingAs($this->penjaga)
            ->post(route('admin.inventaris.transaksi', $barang), [
                'jenis' => 'keluar', 'jumlah' => 3, 'tanggal' => today()->toDateString(),
            ])
            ->assertSessionHasErrors(['jumlah' => 'Stok Gas LPG 3 kg tinggal 2 tabung.']);

        $this->assertSame(2, $barang->refresh()->stok);
        $this->assertDatabaseCount('transaksi_barang', 0);
    }

    public function test_stock_reaching_minimum_notifies_manager_and_penjaga_in_app_and_by_email(): void
    {
        Notification::fake();
        $manager = User::factory()->manager()->create();
        $penjagaNonaktif = User::factory()->penjaga()->create(['status_aktif' => false]);
        $penyewa = User::factory()->penyewa()->create();
        $barang = Barang::factory()->create(['stok' => 4, 'stok_minimum' => 3]);

        $this->actingAs($this->penjaga)->post(route('admin.inventaris.transaksi', $barang), [
            'jenis' => 'keluar', 'jumlah' => 1, 'tanggal' => today()->toDateString(),
        ])->assertSessionHas('sukses', fn (string $pesan) => str_contains($pesan, 'manager dan penjaga sudah diberi tahu'));

        $this->assertDatabaseHas('notifikasi', ['user_id' => $manager->id, 'jenis' => 'stok', 'judul' => 'Stok menipis']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $this->penjaga->id, 'jenis' => 'stok', 'judul' => 'Stok menipis']);
        $this->assertDatabaseMissing('notifikasi', ['user_id' => $penjagaNonaktif->id]);
        $this->assertDatabaseMissing('notifikasi', ['user_id' => $penyewa->id]);
        Notification::assertSentTo([$manager, $this->penjaga], StokMenipis::class);
        Notification::assertNotSentTo([$penjagaNonaktif, $penyewa], StokMenipis::class);
    }

    public function test_raising_minimum_above_stock_on_edit_sends_warning(): void
    {
        Notification::fake();
        $manager = User::factory()->manager()->create();
        $barang = Barang::factory()->create(['nama_barang' => 'Sabun cuci piring', 'stok' => 5, 'stok_minimum' => 2]);

        $this->actingAs($manager)
            ->put(route('admin.inventaris.update', $barang), [
                'nama_barang' => 'Sabun cuci piring', 'kategori' => 'Kebersihan', 'satuan' => 'botol', 'stok_minimum' => 6,
            ])
            ->assertRedirect(route('admin.inventaris.index'))
            ->assertSessionHas('sukses', fn (string $pesan) => str_contains($pesan, 'manager dan penjaga sudah diberi tahu'));

        $this->assertDatabaseHas('notifikasi', ['user_id' => $manager->id, 'jenis' => 'stok']);
        $this->assertDatabaseHas('notifikasi', ['user_id' => $this->penjaga->id, 'jenis' => 'stok']);
        Notification::assertSentTo([$manager, $this->penjaga], StokMenipis::class);
    }

    public function test_editing_item_without_changing_minimum_sends_no_warning(): void
    {
        Notification::fake();
        $barang = Barang::factory()->create(['nama_barang' => 'Gas LPG 3 kg', 'stok' => 2, 'stok_minimum' => 3]);

        $this->actingAs($this->penjaga)->put(route('admin.inventaris.update', $barang), [
            'nama_barang' => 'Gas LPG 3 kg', 'kategori' => 'Dapur', 'satuan' => 'tabung', 'stok_minimum' => 3,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseCount('notifikasi', 0);
        Notification::assertNothingSent();
    }

    public function test_stock_above_minimum_sends_no_warning(): void
    {
        Notification::fake();
        User::factory()->manager()->create();
        $barang = Barang::factory()->create(['stok' => 10, 'stok_minimum' => 3]);

        $this->actingAs($this->penjaga)->post(route('admin.inventaris.transaksi', $barang), [
            'jenis' => 'keluar', 'jumlah' => 1, 'tanggal' => today()->toDateString(),
        ]);

        $this->assertDatabaseCount('notifikasi', 0);
        Notification::assertNothingSent();
    }

    public function test_new_item_with_initial_stock_records_incoming_mutation(): void
    {
        $this->actingAs($this->penjaga)
            ->post(route('admin.inventaris.store'), [
                'nama_barang' => 'Lampu LED 12W', 'kategori' => 'Listrik', 'satuan' => 'buah', 'stok' => 8, 'stok_minimum' => 4,
            ])
            ->assertRedirect(route('admin.inventaris.index'));

        $barang = Barang::query()->where('nama_barang', 'Lampu LED 12W')->firstOrFail();
        $this->assertSame(8, $barang->stok);
        $this->assertSame(JenisTransaksi::Masuk, $barang->transaksi()->first()->jenis);
    }

    public function test_updating_item_cannot_change_stock_directly(): void
    {
        $barang = Barang::factory()->create(['stok' => 5]);

        $this->actingAs($this->penjaga)
            ->put(route('admin.inventaris.update', $barang), [
                'nama_barang' => 'Sabun', 'kategori' => 'Kebersihan', 'satuan' => 'botol', 'stok' => 99, 'stok_minimum' => 2,
            ])
            ->assertSessionHasErrors('stok');

        $this->assertSame(5, $barang->refresh()->stok);
    }

    public function test_duplicate_item_name_is_rejected(): void
    {
        Barang::factory()->create(['nama_barang' => 'Gas LPG 3 kg']);

        $this->actingAs($this->penjaga)
            ->post(route('admin.inventaris.store'), [
                'nama_barang' => 'Gas LPG 3 kg', 'kategori' => 'Dapur', 'satuan' => 'tabung', 'stok' => 1, 'stok_minimum' => 1,
            ])
            ->assertSessionHasErrors(['nama_barang' => 'Barang dengan nama ini sudah ada.']);

        $this->assertDatabaseCount('barang', 1);
    }

    public function test_renaming_item_to_another_items_name_is_rejected_but_keeping_own_name_is_allowed(): void
    {
        Barang::factory()->create(['nama_barang' => 'Tisu toilet']);
        $barang = Barang::factory()->create(['nama_barang' => 'Gas LPG 3 kg', 'stok_minimum' => 1]);
        $data = ['kategori' => 'Dapur', 'satuan' => 'tabung', 'stok_minimum' => 1];

        $this->actingAs($this->penjaga)
            ->put(route('admin.inventaris.update', $barang), ['nama_barang' => 'Tisu toilet', ...$data])
            ->assertSessionHasErrors(['nama_barang' => 'Barang dengan nama ini sudah ada.']);

        $this->actingAs($this->penjaga)
            ->put(route('admin.inventaris.update', $barang), ['nama_barang' => 'Gas LPG 3 kg', ...$data])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.inventaris.index'));
    }
}
