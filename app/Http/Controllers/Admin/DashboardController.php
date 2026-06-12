<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kambing;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalKambing = Kambing::count();
        $kambingTersedia = Kambing::where('status', 'tersedia')->count();
        $totalPesanan = Pesanan::count();
        $pesananPending = Pesanan::whereIn('status_pesanan', [
            'menunggu_pembayaran', 'menunggu_validasi', 'menunggu_diambil', 'diproses'
        ])->count();
        $totalPembeli = User::where('role', 'pembeli')->count();
        $totalPendapatan = Pesanan::where('status_pesanan', 'selesai')->sum('total_harga');
        $pesananTerbaru = Pesanan::with('user')->latest('tanggal_pesan')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalKambing', 'kambingTersedia', 'totalPesanan',
            'pesananPending', 'totalPembeli', 'totalPendapatan', 'pesananTerbaru'
        ));
    }
}
