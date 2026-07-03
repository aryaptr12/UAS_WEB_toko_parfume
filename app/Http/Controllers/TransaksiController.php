<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Supplier;
use App\Models\Transaksi;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['supplier', 'produk'])->orderByDesc('id')->get();
        $suppliers = Supplier::orderBy('nama')->get();
        $produks = Produk::orderBy('nama')->get();

        return view('transaksi.index', [
            'pageTitle' => 'Daftar Transaksi',
            'breadcrumb' => 'Transaksi',
            'transaksis' => $transaksis,
            'suppliers' => $suppliers,
            'produks' => $produks,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'produk_id' => 'required|exists:produks,id',
            'qty' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:500',
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        $harga = $produk->harga_beli;
        $total = $harga * $request->qty;

        Transaksi::create([
            'kode' => $this->generateKode(),
            'supplier_id' => $request->supplier_id,
            'produk_id' => $request->produk_id,
            'qty' => $request->qty,
            'harga' => $harga,
            'total' => $total,
            'tanggal' => now(),
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    public function update(Request $request, Transaksi $transaksi)
    {
        $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'produk_id' => 'required|exists:produks,id',
            'qty' => 'required|integer|min:1',
            'catatan' => 'nullable|string|max:500',
        ]);

        $produk = Produk::findOrFail($request->produk_id);
        $harga = $produk->harga_beli;
        $total = $harga * $request->qty;

        $transaksi->update([
            'supplier_id' => $request->supplier_id,
            'produk_id' => $request->produk_id,
            'qty' => $request->qty,
            'harga' => $harga,
            'total' => $total,
            'catatan' => $request->catatan,
        ]);

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    private function generateKode(): string
    {
        $last = Transaksi::orderByDesc('id')->first();
        $next = $last ? $last->id + 1 : 1;

        return 'TRX' . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }
}
