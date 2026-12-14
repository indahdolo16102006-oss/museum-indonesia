<?php

namespace App\Http\Controllers;

use App\Models\Koleksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKoleksi = Koleksi::count();

        $totalKategori = Koleksi::distinct('kategori')
            ->count('kategori');

        $koleksiTerbaru = Koleksi::latest()
            ->count();

        $koleksis = Koleksi::latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalKoleksi',
            'totalKategori',
            'koleksiTerbaru',
            'koleksis'
        ));
    }
}