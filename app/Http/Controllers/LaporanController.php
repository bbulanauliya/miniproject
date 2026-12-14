<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function cetakPdf(Request $request)
    {
        $peminjamans = Peminjaman::with(['user', 'barang'])
            ->when($request->bulan, fn ($q, $bulan) => $q->whereMonth('tanggal_pinjam', $bulan))
            ->when($request->tahun, fn ($q, $tahun) => $q->whereYear('tanggal_pinjam', $tahun))
            ->orderBy('tanggal_pinjam', 'desc')
            ->get();

        $pdf = Pdf::loadView('laporan.peminjaman_pdf', [
            'peminjamans' => $peminjamans,
            'dicetak' => now()->format('d-m-Y H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('laporan-peminjaman-' . now()->format('Ymd') . '.pdf');
    }
}
