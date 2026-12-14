<?php

namespace App\Http\Controllers;

use App\Models\Koleksi;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanController extends Controller
{
    public function export()
    {
        $koleksis = Koleksi::orderBy('nama_koleksi')->get();

        $pdf = Pdf::loadView('laporan.pdf', compact('koleksis'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-koleksi-museum.pdf');
    }
}