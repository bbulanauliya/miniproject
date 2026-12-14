<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $barangs = Barang::with('kategori')
            ->when($request->q, fn ($q, $kata) => $q->where('nama_barang', 'like', "%{$kata}%"))
            ->when($request->kategori_id, fn ($q, $id) => $q->where('kategori_id', $id))
            ->orderBy('nama_barang')
            ->paginate(9)
            ->withQueryString();

        $kategoris = Kategori::all();

        return view('katalog.index', compact('barangs', 'kategoris'));
    }
}