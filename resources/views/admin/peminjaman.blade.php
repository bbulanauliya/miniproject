@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h1 class="text-2xl font-bold">Daftar Peminjaman</h1>
    <a href="{{ route('laporan.pdf') }}" class="bg-rose-600 text-white px-4 py-2 rounded">Cetak Laporan PDF</a>
</div>

@if (session('success'))
    <div class="bg-emerald-100 text-emerald-800 p-3 rounded mb-4">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="bg-rose-100 text-rose-800 p-3 rounded mb-4">
        @foreach ($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<div class="overflow-x-auto bg-white rounded shadow">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-100 text-left">
            <tr>
                <th class="p-3">Kode</th>
                <th class="p-3">Peminjam</th>
                <th class="p-3">Barang</th>
                <th class="p-3">Jumlah</th>
                <th class="p-3">Tgl Pinjam</th>
                <th class="p-3">Rencana Kembali</th>
                <th class="p-3">Tgl Kembali</th>
                <th class="p-3">Status</th>
                <th class="p-3">Catatan</th>
                <th class="p-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peminjamans as $p)
            <tr class="border-t align-top">
                <td class="p-3">{{ $p->kode_transaksi }}</td>
                <td class="p-3">{{ $p->user->name ?? '-' }}</td>
                <td class="p-3">{{ $p->barang->nama_barang ?? '-' }}</td>
                <td class="p-3">{{ $p->jumlah }}</td>
                <td class="p-3">{{ $p->tanggal_pinjam }}</td>
                <td class="p-3">{{ $p->tanggal_kembali_rencana }}</td>
                <td class="p-3">{{ $p->tanggal_kembali_aktual ?? '-' }}</td>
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
                <td class="p-3">
                    @if ($p->status_transaksi === 'Pending')
                        <form action="{{ url('/admin/peminjaman/'.$p->id.'/approve') }}" method="POST" class="mb-2">
                            @csrf
                            @method('PATCH')
                            <button class="bg-emerald-600 text-white px-3 py-1 rounded w-full">Setujui</button>
                        </form>

                        <form action="{{ url('/admin/peminjaman/'.$p->id.'/reject') }}" method="POST" class="space-y-1">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="catatan_laboran" placeholder="Alasan penolakan" required class="border rounded p-1 w-full">
                            <button class="bg-red-600 text-white px-3 py-1 rounded w-full">Tolak</button>
                        </form>

                    @elseif ($p->status_transaksi === 'Disetujui')
                        <form action="{{ url('/admin/peminjaman/'.$p->id.'/return') }}" method="POST" class="space-y-1">
                            @csrf
                            @method('PATCH')
                            <input type="text" name="catatan_laboran" placeholder="Kondisi alat saat kembali" required class="border rounded p-1 w-full">
                            <button class="bg-blue-600 text-white px-3 py-1 rounded w-full">Kembalikan</button>
                        </form>

                    @else
                        <span class="text-gray-400">-</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="10" class="p-4 text-center text-gray-500">Belum ada pengajuan peminjaman.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $peminjamans->links() }}</div>
@endsection