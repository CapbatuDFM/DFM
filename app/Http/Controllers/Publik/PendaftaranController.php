<?php

namespace App\Http\Controllers\Publik;

use App\Enums\StatusKamar;
use App\Enums\StatusSurvei;
use App\Http\Controllers\Controller;
use App\Models\CalonPenghuni;
use App\Models\JadwalSurvei;
use App\Models\TipeKamar;
use App\Models\User;
use App\Services\CalonPenghuniService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * UC05 Daftar & Jadwalkan Survei: data diri → jadwal survei → kode pendaftaran. Tanpa akun.
 */
class PendaftaranController extends Controller
{
    public function dataDiri(Request $request): View
    {
        return view('publik.daftar.data-diri', [
            'tipe' => TipeKamar::query()->withCount(['kamar as kosong_count' => fn ($q) => $q->where('status', StatusKamar::Kosong)])->orderBy('harga_bulanan')->get(),
            'data' => $request->session()->get('pendaftaran', []),
            'tipeDipilih' => $request->query('tipe'),
        ]);
    }

    public function simpanDataDiri(Request $request): RedirectResponse
    {
        $request->merge(['no_hp' => User::normalisasiNoHp($request->input('no_hp'))]);

        $data = $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'regex:/^08\d{8,12}$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'pekerjaan' => ['nullable', 'string', 'max:100'],
            'tipe_kamar_id' => ['nullable', 'integer', 'exists:tipe_kamar,id'],
            'rencana_masuk' => ['required', 'date_format:Y-m', 'after_or_equal:'.now()->format('Y-m')],
            'setuju' => ['accepted'],
        ], [
            'no_hp.regex' => 'No. HP harus nomor Indonesia yang valid, mis. 0812-3456-7890.',
            'rencana_masuk.after_or_equal' => 'Rencana mulai tinggal paling cepat bulan ini.',
            'setuju.accepted' => 'Anda harus menyetujui penggunaan data diri untuk melanjutkan.',
        ]);

        unset($data['setuju']);
        $data['rencana_masuk'] = $data['rencana_masuk'].'-01';
        $data['persetujuan_data_pada'] = now()->toDateTimeString();
        $request->session()->put('pendaftaran', $data);

        return to_route('daftar.jadwal');
    }

    public function jadwal(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('pendaftaran')) {
            return to_route('daftar');
        }

        return view('publik.daftar.jadwal', [
            'tanggal' => $this->tanggalTersedia(),
            'jam' => $this->jamSurvei(),
            'terisi' => $this->slotTerisi(),
        ]);
    }

    public function simpanJadwal(Request $request, CalonPenghuniService $service): RedirectResponse
    {
        $data = $request->session()->get('pendaftaran');

        if (! $data) {
            return to_route('daftar');
        }

        $pilihan = $request->validate([
            'tanggal' => ['required', 'date', Rule::in($this->tanggalTersedia()->map->toDateString()->all())],
            'jam' => ['required', Rule::in($this->jamSurvei())],
            'catatan' => ['nullable', 'string', 'max:255'],
        ], [
            'tanggal.required' => 'Pilih tanggal survei.',
            'tanggal.in' => 'Tanggal survei tidak tersedia.',
            'jam.required' => 'Pilih jam survei.',
            'jam.in' => 'Jam survei tidak tersedia.',
        ]);

        $calon = $service->daftar($data, $pilihan['tanggal'], $pilihan['jam'], $pilihan['catatan'] ?? null);

        $request->session()->forget('pendaftaran');
        $request->session()->put('calon_selesai', $calon->id);
        $request->session()->put('cek_calon', $calon->id);

        return to_route('daftar.selesai');
    }

    public function selesai(Request $request): View|RedirectResponse
    {
        $calon = CalonPenghuni::query()->with(['surveiTerakhir', 'tipeKamar'])->find($request->session()->get('calon_selesai'));

        if (! $calon) {
            return to_route('beranda');
        }

        return view('publik.daftar.selesai', ['calon' => $calon]);
    }

    /** 7 hari ke depan mulai besok. @return \Illuminate\Support\Collection<int, Carbon> */
    private function tanggalTersedia()
    {
        return collect(range(1, 7))->map(fn (int $hari) => today()->addDays($hari));
    }

    /** @return list<string> */
    private function jamSurvei(): array
    {
        return config('renatha.jam_survei') ?: ['09.00', '11.00', '14.00', '16.00'];
    }

    /** @return array<string, list<string>> [Y-m-d => ['09.00', ...]] */
    private function slotTerisi(): array
    {
        return JadwalSurvei::query()
            ->where('status', StatusSurvei::Dijadwalkan)
            ->whereBetween('tanggal', [today()->addDay(), today()->addDays(7)])
            ->get()
            ->groupBy(fn (JadwalSurvei $j) => $j->tanggal->toDateString())
            ->map(fn ($jadwal) => $jadwal->map->jamTampil()->values()->all())
            ->all();
    }
}
