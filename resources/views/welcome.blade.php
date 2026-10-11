<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIMLAB-RPL</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <nav class="bg-slate-800 text-white">
        <div class="max-w-5xl mx-auto px-4 py-3 flex gap-4">
            <a href="{{ route('dashboard') }}" class="font-bold">SIMLAB-RPL</a>
            <a href="{{ route('barang.index') }}">Inventaris</a>
        </div>
    </nav>
    <main class="max-w-5xl mx-auto p-4">
        @if (session('success'))
            <div class="mb-4 p-3 rounded bg-emerald-100 text-emerald-800">{{ session('success') }}</div>
        @endif
        @yield('content')
    </main>
</body>
</html>
@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Tambah Barang</h1>

<form action="{{ route('barang.store') }}" method="POST" class="bg-white p-4 rounded shadow space-y-4">
    @csrf

    <div>
        <label class="block font-medium">Kode Barang</label>
        <input type="text" name="kode_barang" value="{{ old('kode_barang') }}" class="w-full border rounded p-2">
        @error('kode_barang') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-medium">Nama Barang</label>
        <input type="text" name="nama_barang" value="{{ old('nama_barang') }}" class="w-full border rounded p-2">
        @error('nama_barang') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-medium">Kategori</label>
        <select name="kategori_id" class="w-full border rounded p-2">
            <option value="">-- Pilih Kategori --</option>
            @foreach ($kategoris as $k)
                <option value="{{ $k->id }}" @selected(old('kategori_id') == $k->id)>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
        @error('kategori_id') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-medium">Spesifikasi (opsional)</label>
        <textarea name="spesifikasi" rows="3" class="w-full border rounded p-2">{{ old('spesifikasi') }}</textarea>
        @error('spesifikasi') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-medium">Stok</label>
        <input type="number" name="stok" value="{{ old('stok', 0) }}" class="w-full border rounded p-2">
        @error('stok') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-medium">Kondisi</label>
        <select name="kondisi" class="w-full border rounded p-2">
            @foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $opsi)
                <option value="{{ $opsi }}" @selected(old('kondisi', 'Baik') == $opsi)>{{ $opsi }}</option>
            @endforeach
        </select>
        @error('kondisi') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block font-medium">Status</label>
        <select name="status" class="w-full border rounded p-2">
            @foreach (['Tersedia', 'Dipinjam', 'Maintenance'] as $opsi)
                <option value="{{ $opsi }}" @selected(old('status', 'Tersedia') == $opsi)>{{ $opsi }}</option>
            @endforeach
        </select>
        @error('status') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2">
        <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('barang.index') }}" class="px-4 py-2 border rounded">Batal</a>
    </div>
</form>
@endsection