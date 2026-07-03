<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::with('kategori')->tersedia();

        if ($request->filled('kategori')) {
            $query->where('kategori_id', $request->kategori);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($builder) use ($q) {
                $builder->where('nama', 'like', "%{$q}%")
                    ->orWhere('merk', 'like', "%{$q}%");
            });
        }

        $produks = $query->orderBy('nama')->get();
        $kategoris = Kategori::orderBy('kategori')->get();
        $activeKategori = $request->kategori;

        return view('shop.index', compact('produks', 'kategoris', 'activeKategori'));
    }

    public function show(Produk $produk)
    {
        $produk->load('kategori');
        $related = Produk::with('kategori')
            ->tersedia()
            ->where('kategori_id', $produk->kategori_id)
            ->where('id', '!=', $produk->id)
            ->take(4)
            ->get();

        return view('shop.show', compact('produk', 'related'));
    }
}
