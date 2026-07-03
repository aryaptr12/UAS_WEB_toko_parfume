<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;

class HomeController extends Controller
{
    public function index()
    {
        $featured = Produk::with('kategori')->tersedia()->orderByDesc('id')->take(6)->get();
        $kategoris = Kategori::withCount('produks')->orderBy('kategori')->get();

        return view('home', compact('featured', 'kategoris'));
    }
}
