<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Kambing;
use App\Models\Keranjang;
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
        // Support both single kambing_id and array kambing_id[]
        $rules = [
            'metode_pembayaran' => 'required|in:cash,transfer',
            'catatan' => 'nullable|string|max:500',
        ];

        if ($request->has('kambing_id') && !is_array($request->kambing_id)) {
            // Single goat purchase
            $rules['kambing_id'] = 'required|exists:kambing,id';
        } else {
            // Multi-goat purchase from cart
            $rules['kambing_id'] = 'required|array|min:1';
            $rules['kambing_id.*'] = 'exists:kambing,id';
        }

        $validated = $request->validate($rules);

        // Normalize to array
        $kambingIds = is_array($validated['kambing_id'])
            ? $validated['kambing_id']
            : [$validated['kambing_id']];

        $kambingList = Kambing::whereIn('id', $kambingIds)->get();

        // Check all goats are still available
        foreach ($kambingList as $kambing) {
            if ($kambing->status !== 'tersedia') {
                return back()->with('error', "Maaf, kambing {$kambing->jenis} sudah tidak tersedia.");
            }
        }

        DB::transaction(function () use ($kambingList, $validated) {
            $totalHarga = $kambingList->sum('harga');

            // Determine initial status based on payment method
            $statusAwal = $validated['metode_pembayaran'] === 'cash'
                ? 'menunggu_diambil'
                : 'menunggu_pembayaran';

            // Create the order
            $pesanan = Pesanan::create([
                'user_id' => Auth::id(),
                'tanggal_pesan' => now(),
                'total_harga' => $totalHarga,
                'metode_pembayaran' => $validated['metode_pembayaran'],
                'status_pesanan' => $statusAwal,
                'catatan' => $validated['catatan'] ?? null,
            ]);

            // Create order details for each goat
            foreach ($kambingList as $kambing) {
                DetailPesanan::create([
                    'pesanan_id' => $pesanan->id,
                    'kambing_id' => $kambing->id,
                    'harga_satuan' => $kambing->harga,
                ]);

                // Mark goat as sold
                $kambing->update(['status' => 'terjual']);
            }

            // Clear the user's cart
            Keranjang::where('user_id', Auth::id())->delete();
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
