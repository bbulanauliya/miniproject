<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Peminjaman</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #111; }
        h2 { margin: 0; text-align: center; }
        p.sub { margin: 4px 0 14px; text-align: center; color: #555; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 5px 6px; text-align: left; }
        th { background: #e5e7eb; }
        .foot { margin-top: 12px; font-size: 10px; color: #555; }
    </style>
</head>
<body>
    <h2>Rekapitulasi Peminjaman Barang</h2>
    <p class="sub">SIMLAB-RPL &mdash; dicetak {{ $dicetak }}</p>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Transaksi</th>
                <th>Peminjam</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Tgl Pinjam</th>
                <th>Rencana Kembali</th>
                <th>Tgl Kembali</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($peminjamans as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->kode_transaksi }}</td>
                <td>{{ $p->user->name ?? '-' }}</td>
                <td>{{ $p->barang->nama_barang ?? '-' }}</td>
                <td>{{ $p->jumlah }}</td>
                <td>{{ $p->tanggal_pinjam }}</td>
                <td>{{ $p->tanggal_kembali_rencana }}</td>
                <td>{{ $p->tanggal_kembali_aktual ?? '-' }}</td>
                <td>{{ $p->status_transaksi }}</td>
            </tr>
            @empty
            <tr><td colspan="9" style="text-align:center;">Tidak ada data transaksi.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="foot">Total transaksi: {{ $peminjamans->count() }}</p>
</body>
</html>