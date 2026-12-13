@extends('layouts.app')

@section('content')
<h1 class="text-xl font-bold mb-4">Tambah Barang</h1>

<form action="{{ route('barang.store') }}" method="POST" enctype="multipart/form-data" class="bg-white p-4 rounded shadow space-y-4">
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

    <div>
        <label class="block font-medium">Foto Barang (opsional)</label>
        <input type="file" name="foto" accept="image/*" class="w-full border rounded p-2">
        <p class="text-gray-500 text-xs mt-1">Format jpg, jpeg, png, webp. Maksimal 2 MB.</p>
        @error('foto') <p class="text-red-600 text-sm">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-2">
        <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded">Simpan</button>
        <a href="{{ route('barang.index') }}" class="px-4 py-2 border rounded">Batal</a>
    </div>
</form>
@endsection