@php
    $field = 'w-full border rounded p-2';
    $err = 'text-red-600 text-sm mt-1';
@endphp

<div class="mb-3">
    <label>Kode Barang</label>
    <input type="text" name="kode_barang" class="{{ $field }}" value="{{ old('kode_barang', $barang->kode_barang ?? '') }}">
    @error('kode_barang')<p class="{{ $err }}">{{ $message }}</p>@enderror
</div>

<div class="mb-3">
    <label>Nama Barang</label>
    <input type="text" name="nama_barang" class="{{ $field }}" value="{{ old('nama_barang', $barang->nama_barang ?? '') }}">
    @error('nama_barang')<p class="{{ $err }}">{{ $message }}</p>@enderror
</div>

<div class="mb-3">
    <label>Kategori</label>
    <select name="kategori_id" class="{{ $field }}">
        <option value="">-- Pilih --</option>
        @foreach ($kategoris as $k)
            <option value="{{ $k->id }}" {{ old('kategori_id', $barang->kategori_id ?? '') == $k->id ? 'selected' : '' }}>
                {{ $k->nama_kategori }}
            </option>
        @endforeach
    </select>
    @error('kategori_id')<p class="{{ $err }}">{{ $message }}</p>@enderror
</div>

<div class="mb-3">
    <label>Spesifikasi (opsional)</label>
    <textarea name="spesifikasi" class="{{ $field }}">{{ old('spesifikasi', $barang->spesifikasi ?? '') }}</textarea>
    @error('spesifikasi')<p class="{{ $err }}">{{ $message }}</p>@enderror
</div>

<div class="mb-3">
    <label>Stok</label>
    <input type="number" name="stok" class="{{ $field }}" value="{{ old('stok', $barang->stok ?? 0) }}">
    @error('stok')<p class="{{ $err }}">{{ $message }}</p>@enderror
</div>

<div class="mb-3">
    <label>Kondisi</label>
    <select name="kondisi" class="{{ $field }}">
        @foreach (['Baik', 'Rusak Ringan', 'Rusak Berat'] as $o)
            <option value="{{ $o }}" {{ old('kondisi', $barang->kondisi ?? 'Baik') == $o ? 'selected' : '' }}>{{ $o }}</option>
        @endforeach
    </select>
    @error('kondisi')<p class="{{ $err }}">{{ $message }}</p>@enderror
</div>

<div class="mb-3">
    <label>Status</label>
    <select name="status" class="{{ $field }}">
        @foreach (['Tersedia', 'Dipinjam', 'Maintenance'] as $o)
            <option value="{{ $o }}" {{ old('status', $barang->status ?? 'Tersedia') == $o ? 'selected' : '' }}>{{ $o }}</option>
        @endforeach
    </select>
    @error('status')<p class="{{ $err }}">{{ $message }}</p>@enderror
</div>

<div class="mb-3">
    <label>Foto Barang (opsional)</label>
    @if(isset($barang) && $barang->foto)