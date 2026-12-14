<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminPeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('user', 'barang')->latest()->paginate(10);
        return view('admin.peminjaman', compact('peminjamans'));
    }

    public function approve($id)
    {
        DB::transaction(function () use ($id) {
            $pinjam = Peminjaman::lockForUpdate()->findOrFail($id);
            abort_if($pinjam->status_transaksi !== 'Pending', 422, 'Sudah diproses.');

            $barang = Barang::lockForUpdate()->findOrFail($pinjam->barang_id);
            abort_if($barang->stok < $pinjam->jumlah, 422, 'Stok tidak cukup.');

            $barang->decrement('stok', $pinjam->jumlah);
            $pinjam->update(['status_transaksi' => 'Disetujui']);
        });

        return back()->with('success', 'Peminjaman disetujui.');
    }

    public function reject(Request $request, $id)
    {
        $data = $request->validate(['catatan_laboran' => 'required|string']);

        DB::transaction(function () use ($id, $data) {
            $pinjam = Peminjaman::lockForUpdate()->findOrFail($id);
            abort_if($pinjam->status_transaksi !== 'Pending', 422, 'Sudah diproses.');
            $pinjam->update($data + ['status_transaksi' => 'Ditolak']);
        });

        return back()->with('success', 'Peminjaman ditolak.');
    }

    public function returnItem(Request $request, $id)
    {
        $data = $request->validate(['catatan_laboran' => 'required|string']);

        DB::transaction(function () use ($id, $data) {
            $pinjam = Peminjaman::lockForUpdate()->findOrFail($id);
            abort_if($pinjam->status_transaksi !== 'Disetujui', 422, 'Sudah diproses.');

            Barang::lockForUpdate()->findOrFail($pinjam->barang_id)->increment('stok', $pinjam->jumlah);
            $pinjam->update($data + [
                'status_transaksi' => 'Dikembalikan',
                'tanggal_kembali_aktual' => now()->toDateString(),
            ]);
        });

        return back()->with('success', 'Barang dikembalikan.');
    }
}