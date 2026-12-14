<x-app-layout>
    <div class="max-w-5xl mx-auto p-4 space-y-4">
        <h2 class="font-semibold text-xl">riwayat.index pinjam</h2>
        <a href="{{ route('katalog.index') }}" class="text-indigo-600 underline">Kembali ke katalog.index</a>

        @forelse ($riwayat.index as $item)
            <div class="bg-white rounded-lg shadow p-4">
                <p class="font-semibold">{{ $item->barang->nama_barang }} ({{ $item->jumlah }} unit)</p>
                <p class="text-sm text-gray-600">{{ $item->kode_transaksi }}</p>
                <p class="text-sm">{{ $item->tanggal_pinjam }} sampai {{ $item->tanggal_kembali_rencana }}</p>
                <span class="inline-block px-2 py-1 rounded text-sm {{ [
                    'Pending' => 'bg-amber-100 text-amber-800',
                    'Disetujui' => 'bg-sky-100 text-sky-800',
                    'Dikembalikan' => 'bg-emerald-100 text-emerald-800',
                    'Ditolak' => 'bg-rose-100 text-rose-800',
                ][$item->status_transaksi] }}">{{ $item->status_transaksi }}</span>
            </div>
        @empty
            <p>Belum ada pengajuan.</p>
        @endforelse

        {{ $riwayat.index->links() }}
    </div>
</x-app-layout>