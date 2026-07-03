<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use App\Models\Kategori;
use Illuminate\Http\Request;

class JasaController extends Controller
{
    public function index()
    {
        $jasas = Jasa::with('kategori')->orderBy('id')->get();
        $kategoris = Kategori::orderBy('kategori')->get();

        return view('jasa.index', [
            'pageTitle' => 'Daftar Jasa',
            'breadcrumb' => 'Daftar Jasa',
            'jasas' => $jasas,
            'kategoris' => $kategoris,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:150',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'harga' => 'required|numeric|min:0',
        ]);

        Jasa::create($request->only('nama', 'kategori_id', 'harga'));

        return redirect()->route('admin.jasa.index')->with('success', 'Jasa berhasil ditambahkan.');
    }

    public function update(Request $request, Jasa $jasa)
    {
        $request->validate([
            'nama' => 'required|string|max:150',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'harga' => 'required|numeric|min:0',
        ]);

        $jasa->update($request->only('nama', 'kategori_id', 'harga'));

        return redirect()->route('admin.jasa.index')->with('success', 'Jasa berhasil diperbarui.');
    }

    public function destroy(Jasa $jasa)
    {
        $jasa->delete();

        return redirect()->route('admin.jasa.index')->with('success', 'Jasa berhasil dihapus.');
    }
}
