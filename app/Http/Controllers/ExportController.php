<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Exports\PeminjamanExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportController extends Controller
{
    public function exportExcel()
    {
        return Excel::download(new PeminjamanExport, 'data_peminjaman_' . date('Y-m-d') . '.xlsx');
    }

    public function exportPdf()
    {
        $data = Peminjaman::with(['peminjam', 'peralatan'])->latest()->get();
        $pdf = Pdf::loadView('exports.peminjaman_pdf', compact('data'));
        return $pdf->download('data_peminjaman_' . date('Y-m-d') . '.pdf');
    }
}
