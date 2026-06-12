<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with('user');

        if ($request->filled('status')) {
            $query->where('status_pesanan', $request->status);
        }

        if ($request->filled('metode')) {
            $query->where('metode_pembayaran', $request->metode);
        }

        $pesanan = $query->latest('tanggal_pesan')->paginate(10);

        return view('admin.pesanan.index', compact('pesanan'));
    }

    public function show(Pesanan $pesanan)
    {
        $pesanan->load(['user', 'detailPesanan.kambing', 'pembayaranTransfer']);

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function updateStatus(Request $request, Pesanan $pesanan)
    {
        $validated = $request->validate([
            'status_pesanan' => 'required|in:menunggu_pembayaran,menunggu_validasi,menunggu_diambil,diproses,selesai,dibatalkan',
        ]);

        $pesanan->update($validated);

        // If order is completed or cancelled, update kambing status accordingly
        if ($validated['status_pesanan'] === 'dibatalkan') {
            foreach ($pesanan->detailPesanan as $detail) {
                $detail->kambing->update(['status' => 'tersedia']);
            }
        }

        return redirect()->route('admin.pesanan.show', $pesanan)
            ->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
