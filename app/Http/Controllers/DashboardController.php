<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use App\Models\Kategori;
use App\Models\Produk;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'pageTitle' => 'Dashboard',
            'breadcrumb' => 'Dashboard',
            'totalProduk' => Produk::count(),
            'totalKategori' => Kategori::count(),
            'totalJasa' => Jasa::count(),
            'stokRendah' => Produk::where('stok', '<', 10)->count(),
        ]);
    }
}
