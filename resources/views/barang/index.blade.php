@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Data Barang</h1>
    <a href="{{ route('barang.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">+ Tambah Barang</a>
</div>

@if (session('success'))
    <div class="bg-emerald-100 text-emerald-800 p-3 rounded mb-4">{{ session('success') }}</div>
@endif

<div class="overflow-x-auto bg-white rounded shadow">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="p-3">No</th><th class="p-3">Foto</th><th class="p-3">Kode</th><th class="p-3">Nama</th>
                <th class="p-3">Kategori</th><th class="p-3">Stok</th><th class="p-3">Kondisi</th>
                <th class="p-3">Status</th><th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barangs as $b)
            <tr class="border-t">
                <td class="p-3">{{ $loop->iteration }}</td>
                <td class="p-3">
                    @if($b->foto)
                        <img src="{{ asset('storage/'.$b->foto) }}" alt="{{ $b->nama_barang }}" style="width:48px;height:48px;object-fit:cover;border-radius:4px;">
                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
                <td class="p-3">{{ $b->kode_barang }}</td>
                <td class="p-3">{{ $b->nama_barang }}</td>
                <td class="p-3">{{ $b->kategori->nama_kategori ?? '-' }}</td>
                <td class="p-3">{{ $b->stok }}</td>
                <td class="p-3">{{ $b->kondisi }}</td>
                <td class="p-3">
                    @php
                        $warna = match($b->status) {
                            'Tersedia' => 'bg-emerald-100 text-emerald-800',
                            'Dipinjam' => 'bg-rose-100 text-rose-800',
                            default => 'bg-amber-100 text-amber-800',
                        };
                    @endphp
                    <span class="px-2 py-1 rounded text-xs {{ $warna }}">{{ $b->status }}</span>
                </td>
                <td class="p-3 flex gap-2">
                    <a href="{{ route('barang.edit', $b) }}" class="bg-yellow-500 text-white px-3 py-1 rounded">Edit</a>
                    <form action="{{ route('barang.destroy', $b) }}" method="POST"
                          onsubmit="return confirm('Yakin hapus barang ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-600 text-white px-3 py-1 rounded">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" class="p-4 text-center text-gray-500">Belum ada data barang.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection