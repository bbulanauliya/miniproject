<x-app-layout>
    <div class="max-w-7xl mx-auto p-4 space-y-6">
        <h2 class="font-semibold text-xl">katalog.index alat lab</h2>

        @if (session('success'))
            <div class="p-3 rounded bg-emerald-100 text-emerald-800">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
            <div class="p-3 rounded bg-rose-100 text-rose-800">{{ $errors->first() }}</div>
        @endif

        <form method="GET" action="{{ route('katalog.index') }}" class="flex flex-col sm:flex-row gap-3">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari nama alat" class="flex-1 rounded-md border-gray-300">
            <select name="kategori" class="rounded-md border-gray-300">
                <option value="">Semua kategori</option>
                @foreach ($kategoris as $kategori)
                    <option value="{{ $kategori->id }}" @selected(request('kategori') == $kategori->id)>{{ $kategori->nama_kategori }}</option>
                @endforeach
            </select>
            <button class="px-4 py-2 rounded-md bg-indigo-600 text-white">Cari</button>
        </form>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse ($barangs as $barang)
                <div class="bg-white rounded-lg shadow p-4 space-y-2">
                    @if ($barang->foto)
                        <img src="{{ asset('storage/' . $barang->foto) }}" alt="{{ $barang->nama_barang }}" class="w-full h-44 object-cover">
                    @endif
                    <h3 class="font-semibold">{{ $barang->nama_barang }}</h3>
                    <p class="text-sm text-gray-600">{{ $barang->kategori->nama_kategori ?? '-' }}</p>
                    <p class="text-sm">Sisa stok: {{ $barang->stok }}</p>

                    @if ($barang->stok > 0)
                        <details>
                            <summary class="cursor-pointer text-center py-2 rounded-md bg-indigo-600 text-white">Ajukan pinjam</summary>
                            <form method="POST" action="{{ route('peminjaman.store') }}" class="mt-3 space-y-2 text-sm">
                                @csrf
                                <input type="hidden" name="barang_id" value="{{ $barang->id }}">
                                <label class="block">Jumlah
                                    <input type="number" name="jumlah" min="1" max="{{ $barang->stok }}" value="1" required class="w-full rounded-md border-gray-300">
                                </label>
                                <label class="block">Tanggal pinjam
                                    <input type="date" name="tanggal_pinjam" min="{{ today()->toDateString() }}" required class="w-full rounded-md border-gray-300">
                                </label>
                                <label class="block">Tanggal kembali
                                    <input type="date" name="tanggal_kembali_rencana" min="{{ today()->toDateString() }}" required class="w-full rounded-md border-gray-300">
                                </label>
                                <button class="w-full py-2 rounded-md bg-gray-800 text-white">Kirim pengajuan</button>
                            </form>
                        </details>
                    @else
                        <button disabled class="w-full py-2 rounded-md bg-gray-300 text-gray-600">Stok habis</button>
                    @endif
                </div>
            @empty
                <p>Alat tidak ditemukan.</p>
            @endforelse
        </div>

        {{ $barangs->links() }}
    </div>
</x-app-layout>