<?php

namespace App\Http\Controllers\Admin;

use App\Exports\KualitasDataExport;
use App\Http\Controllers\Controller;
use App\Services\KualitasDataService;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * Cek kualitas data (khusus manager): completeness, uniqueness, consistency, timeliness.
 */
class KualitasDataController extends Controller
{
    public function index(KualitasDataService $service): View
    {
        return view('admin.kualitas-data.index', ['hasil' => $service->periksa()]);
    }

    public function excel(KualitasDataService $service): BinaryFileResponse
    {
        $hasil = $service->periksa();

        return Excel::download(new KualitasDataExport($hasil), 'kualitas-data-renatha-'.$hasil['diperiksa_pada']->format('Ymd-Hi').'.xlsx');
    }
}
