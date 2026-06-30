<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = DB::table('barang')->count();

        $totalKategori = DB::table('kategori')->count();

        $totalLokasi = DB::table('lokasi')->count();

        $totalStok = DB::table('barang')->sum('stok');

        return view('dashboard', compact(
            'totalBarang',
            'totalKategori',
            'totalLokasi',
            'totalStok'
        ));
    }
}