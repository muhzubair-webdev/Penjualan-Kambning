<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Kambing;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PesananController extends Controller
{
    public function index()
    {
        $pesanan = Pesanan::where('user_id', Auth::id())
            ->with('detailPesanan.kambing')
            ->latest('tanggal_pesan')
            ->paginate(10);

        return view('pesanan.index', compact('pesanan'));
    }

    public function show(Pesanan $pesanan)
    {
        // Ensure the buyer can only view their own orders
        if ($pesanan->user_id !== Auth::id()) {
            abort(403);
        }

        $pesanan->load(['detailPesanan.kambing', 'pembayaranTransfer']);

        return view('pesanan.show', compact('pesanan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kambing_id' => 'required|exists:kambing,id',
            'metode_pembayaran' => 'required|in:cash,transfer',
            'catatan' => 'nullable|string|max:500',
        ]);

        $kambing = Kambing::findOrFail($validated['kambing_id']);

        // Check if goat is still available
        if ($kambing->status !== 'tersedia') {
            return back()->with('error', 'Maaf, kambing ini sudah tidak tersedia.');
        }

        DB::transaction(function () use ($kambing, $validated) {
            // Determine initial status based on payment method
            $statusAwal = $validated['metode_pembayaran'] === 'cash'
                ? 'menunggu_diambil'
                : 'menunggu_pembayaran';

            // Create the order
            $pesanan = Pesanan::create([
                'user_id' => Auth::id(),
                'tanggal_pesan' => now(),
                'total_harga' => $kambing->harga,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status_pesanan' => $statusAwal,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            // Create the order detail
            DetailPesanan::create([
                'pesanan_id' => $pesanan->id,
                'kambing_id' => $kambing->id,
                'harga_satuan' => $kambing->harga,
            ]);

            // Mark goat as sold
            $kambing->update(['status' => 'terjual']);
        });

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dibuat!');
    }

    public function cancel(Pesanan $pesanan)
    {
        // Ensure the buyer can only cancel their own orders
        if ($pesanan->user_id !== Auth::id()) {
            abort(403);
        }

        // Can only cancel if status is still pending
        if (!in_array($pesanan->status_pesanan, ['menunggu_pembayaran', 'menunggu_diambil'])) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($pesanan) {
            $pesanan->update(['status_pesanan' => 'dibatalkan']);

            // Return goat status to available
            foreach ($pesanan->detailPesanan as $detail) {
                $detail->kambing->update(['status' => 'tersedia']);
            }
        });

        return redirect()->route('pesanan.index')
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
