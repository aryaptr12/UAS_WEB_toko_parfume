<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    private array $parfumRules = [
        'nama' => 'required|string|max:150',
        'kategori_id' => 'nullable|exists:kategoris,id',
        'merk' => 'nullable|string|max:100',
        'deskripsi' => 'nullable|string',
        'jenis' => 'nullable|string|max:20',
        'ukuran_ml' => 'nullable|integer|min:1|max:500',
        'gambar' => 'nullable|url|max:500',
        'harga_beli' => 'required|numeric|min:0',
        'harga_jual' => 'required|numeric|min:0',
        'diskon' => 'nullable|integer|min:0|max:100',
        'stok' => 'nullable|integer|min:0',
    ];

    public function index()
    {
        $produks = Produk::with('kategori')->orderBy('id')->get();
        $kategoris = Kategori::orderBy('kategori')->get();

        return view('produk.index', [
            'pageTitle' => 'Daftar Parfum',
            'breadcrumb' => 'Daftar Parfum',
            'produks' => $produks,
            'kategoris' => $kategoris,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate($this->parfumRules);

        $data = $request->only('nama', 'kategori_id', 'merk', 'deskripsi', 'jenis', 'ukuran_ml', 'gambar', 'harga_beli', 'harga_jual', 'diskon', 'stok');
        $data['kode'] = $this->generateKode();
        $data['diskon'] = $data['diskon'] ?? 0;
        $data['stok'] = $data['stok'] ?? 0;
        $data['jenis'] = $data['jenis'] ?? 'EDP';
        $data['ukuran_ml'] = $data['ukuran_ml'] ?? 100;

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Parfum berhasil ditambahkan.');
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate($this->parfumRules);

        $produk->update($request->only('nama', 'kategori_id', 'merk', 'deskripsi', 'jenis', 'ukuran_ml', 'gambar', 'harga_beli', 'harga_jual', 'diskon', 'stok'));

        return redirect()->route('admin.produk.index')->with('success', 'Parfum berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Parfum berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'exists:produks,id']);

        Produk::whereIn('id', $request->ids)->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Parfum terpilih berhasil dihapus.');
    }

    private function generateKode(): string
    {
        $last = Produk::orderByDesc('id')->first();
        $next = $last ? $last->id + 1 : 1;

        return 'PRF' . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }
}
