<?php

namespace App\Http\Controllers\Admin;

use App\Exports\LaporanExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LaporanRequest;
use App\Models\Barang;
use App\Services\LaporanService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * UC42 Lihat Laporan «extend» UC43 Export Laporan (khusus manager).
 */
class LaporanController extends Controller
{
    public function index(LaporanRequest $request, LaporanService $service): View
    {
        return view('admin.laporan.index', [
            ...$this->data($request, $service),
            'tahunGrafik' => $request->tahunGrafik(),
            'barangGrafik' => $request->barangGrafik(),
            'stokBulanan' => $service->pemakaianStokBulanan($request->tahunGrafik(), $request->barangGrafik()),
            'semuaBarang' => Barang::query()->orderBy('nama_barang')->get(['id', 'nama_barang', 'satuan']),
        ]);
    }

    public function pdf(LaporanRequest $request, LaporanService $service): Response
    {
        $data = $this->data($request, $service);

        return Pdf::loadView('admin.laporan.pdf', $data)
            ->setPaper('a4', 'portrait')
            ->download($this->namaBerkas($data).'.pdf');
    }

    public function excel(LaporanRequest $request, LaporanService $service): BinaryFileResponse
    {
        $data = $this->data($request, $service);

        return Excel::download(new LaporanExport($data), $this->namaBerkas($data).'.xlsx');
    }

    /** @return array<string, mixed> */
    private function data(LaporanRequest $request, LaporanService $service): array
    {
        $dari = $request->dari();
        $sampai = $request->sampai();

        return [
            'dari' => $dari,
            'sampai' => $sampai,
            'pembayaran' => $service->rekapPembayaran($dari, $sampai),
            'okupansi' => $service->okupansi(),
            'keluar' => $service->penghuniKeluar($dari, $sampai),
            'stok' => $service->pemakaianStok($dari, $sampai),
        ];
    }

    /** @param  array<string, mixed>  $data */
    private function namaBerkas(array $data): string
    {
        return 'laporan-renatha-'.$data['dari']->format('Ymd').'-'.$data['sampai']->format('Ymd');
    }
}
