<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tanggalMulai = $request->input('tanggal_mulai', now()->startOfMonth()->toDateString());
        $tanggalSelesai = $request->input('tanggal_selesai', now()->toDateString());

        $pesanan = Pesanan::with(['user', 'detailPesanan.kambing'])
            ->where('status_pesanan', 'selesai')
            ->whereBetween('tanggal_pesan', [$tanggalMulai, $tanggalSelesai . ' 23:59:59'])
            ->latest('tanggal_pesan')
            ->get();

        $totalPendapatan = $pesanan->sum('total_harga');
        $totalTransaksi = $pesanan->count();
        $pendapatanCash = $pesanan->where('metode_pembayaran', 'cash')->sum('total_harga');
        $pendapatanTransfer = $pesanan->where('metode_pembayaran', 'transfer')->sum('total_harga');

        return view('admin.laporan.index', compact(
            'pesanan', 'totalPendapatan', 'totalTransaksi',
            'pendapatanCash', 'pendapatanTransfer',
            'tanggalMulai', 'tanggalSelesai'
        ));
    }
}
