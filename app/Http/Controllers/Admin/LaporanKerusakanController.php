<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StatusLaporan;
use App\Http\Controllers\Controller;
use App\Models\LaporanKerusakan;
use App\Services\LaporanKerusakanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * UC33 Tindak Lanjuti Laporan Kerusakan (baru → diproses → selesai).
 */
class LaporanKerusakanController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->validate(['tab' => ['nullable', Rule::in(['aktif', 'selesai'])]])['tab'] ?? 'aktif';

        $laporan = LaporanKerusakan::query()
            ->with(['penghuni.user', 'kamar'])
            ->when($tab === 'aktif', fn ($q) => $q->whereIn('status', [StatusLaporan::Baru, StatusLaporan::Diproses])
                ->orderByRaw("case status when 'baru' then 0 else 1 end")
                ->orderByRaw("case urgensi when 'mendesak' then 0 else 1 end"))
            ->when($tab === 'selesai', fn ($q) => $q->where('status', StatusLaporan::Selesai))
            ->latest('tanggal_lapor')
            ->paginate(24)
            ->withQueryString();

        return view('admin.laporan-kerusakan.index', ['laporan' => $laporan, 'tab' => $tab]);
    }

    public function proses(Request $request, LaporanKerusakan $laporan, LaporanKerusakanService $service): RedirectResponse
    {
        $data = $request->validate(['catatan_penanganan' => ['required', 'string', 'max:500']], [], ['catatan_penanganan' => 'pesan untuk penyewa']);

        $service->proses($laporan, $request->user(), $data['catatan_penanganan']);

        return back()->with('sukses', 'Laporan '.$laporan->kode().' diproses. Penyewa sudah diberi tahu.');
    }

    public function selesai(Request $request, LaporanKerusakan $laporan, LaporanKerusakanService $service): RedirectResponse
    {
        $data = $request->validate(['catatan_penanganan' => ['nullable', 'string', 'max:500']], [], ['catatan_penanganan' => 'catatan']);

        $service->selesai($laporan, $request->user(), $data['catatan_penanganan'] ?? null);

        return back()->with('sukses', 'Laporan '.$laporan->kode().' selesai. Penyewa sudah diberi tahu.');
    }

    public function foto(LaporanKerusakan $laporan): StreamedResponse
    {
        abort_unless($laporan->foto && Storage::disk('local')->exists($laporan->foto), 404);

        return Storage::disk('local')->response($laporan->foto);
    }
}
