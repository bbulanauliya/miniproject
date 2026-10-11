<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    public function dashboard()
    {
        $total = Barang::count();
        $tersedia = Barang::where('status', 'Tersedia')->count();
        $dipinjamMaintenance = Barang::whereIn('status', ['Dipinjam', 'Maintenance'])->count();

        return view('dashboard', compact('total', 'tersedia', 'dipinjamMaintenance'));
    }

    public function index()
    {
        //
    }

    public function create()
    {
        $kategoris = Kategori::all();
        return view('barang.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|max:20|unique:barangs,kode_barang',
            'nama_barang' => 'required|string|min:3|max:150',
            'kategori_id' => 'required|exists:kategoris,id',
            'spesifikasi' => 'nullable|string',
            'stok'        => 'required|integer|min:0',
            'kondisi'     => 'required|in:Baik,Rusak Ringan,Rusak Berat',
            'status'      => 'required|in:Tersedia,Dipinjam,Maintenance',
        ]);

        Barang::create($validated);

        return redirect()->route('barang.index')->with('success', 'Data barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        //
    }

    public function update(Request $request, Barang $barang)
    {
        //
    }

    public function destroy(Barang $barang)
    {
        //
    }
}