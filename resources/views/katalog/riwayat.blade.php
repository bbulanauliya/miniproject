@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Riwayat Peminjaman</h1>

@if (session('success'))
    <div class="bg-emerald-100 text-emerald-800 p-3 rounded mb-4">{{ session('success') }}</div>
@endif

<div class="overflow-x-auto bg-white rounded shadow">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="p-3">Kode</th>
                <th class="p-3">Barang</th>
                <th class="p-3">Jumlah</th>
                <th class="p-3">Tgl Pinjam</th>
                <th class="p-3">Rencana Kembali</th>
                <th class="p-3">Status</th>
                <th class="p-3">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peminjamans as $p)
            <tr class="border-t">
                <td class="p-3">{{ $p->kode_transaksi }}</td>
                <td class="p-3">{{ $p->barang->nama_barang ?? '-' }}</td>
                <td class="p-3">{{ $p->jumlah }}</td>
                <td class="p-3">{{ $p->tanggal_pinjam }}</td>
                <td class="p-3">{{ $p->tanggal_kembali_rencana }}</td>
                <td class="p-3">
                    @php
                        $warna = match($p->status_transaksi) {
                            'Pending' => 'bg-amber-100 text-amber-800',
                            'Disetujui' => 'bg-sky-100 text-sky-800',
                            'Dikembalikan' => 'bg-emerald-100 text-emerald-800',
                            default => 'bg-rose-100 text-rose-800',
                        };
                    @endphp
                    <span class="px-2 py-1 rounded text-xs {{ $warna }}">{{ $p->status_transaksi }}</span>
                </td>
                <td class="p-3">{{ $p->catatan_laboran ?? '-' }}</td>
            </tr>
            @empty
            <tr><td colspan="7" class="p-4 text-center text-gray-500">Belum ada riwayat peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $peminjamans->links() }}</div>
@endsection