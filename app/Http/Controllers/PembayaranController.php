<?php

namespace App\Http\Controllers;

use App\Models\PembayaranTransfer;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PembayaranController extends Controller
{
    public function create(Pesanan $pesanan)
    {
        // Ensure the buyer can only upload proof for their own orders
        if ($pesanan->user_id !== Auth::id()) {
            abort(403);
        }

        // Can only upload if transfer and status is menunggu_pembayaran
        if ($pesanan->metode_pembayaran !== 'transfer' || $pesanan->status_pesanan !== 'menunggu_pembayaran') {
            return back()->with('error', 'Bukti pembayaran tidak dapat diunggah untuk pesanan ini.');
        }

        return view('pembayaran.create', compact('pesanan'));
    }

    public function store(Request $request, Pesanan $pesanan)
    {
        // Ensure the buyer can only upload proof for their own orders
        if ($pesanan->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'foto_bukti' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = $request->file('foto_bukti')->store('bukti_transfer', 'public');

        PembayaranTransfer::create([
            'pesanan_id' => $pesanan->id,
            'foto_bukti' => $path,
            'tanggal_upload' => now(),
        ]);

        $pesanan->update(['status_pesanan' => 'menunggu_validasi']);

        return redirect()->route('pesanan.show', $pesanan)
            ->with('success', 'Bukti transfer berhasil diunggah! Menunggu validasi admin.');
    }
}
