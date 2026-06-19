<?php

namespace App\Http\Controllers;

use App\Models\Keranjang;
use App\Models\Kambing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KeranjangController extends Controller
{
    public function index()
    {
        $items = Keranjang::where('user_id', Auth::id())
            ->with('kambing')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'kambing_id' => $item->kambing_id,
                    'jenis' => $item->kambing->jenis,
                    'harga' => $item->kambing->harga,
                    'harga_formatted' => $item->kambing->harga_formatted,
                    'berat' => $item->kambing->berat,
                    'umur' => $item->kambing->umur,
                    'foto' => $item->kambing->foto ? asset('storage/' . $item->kambing->foto) : null,
                    'status' => $item->kambing->status,
                ];
            });

        $total = $items->sum('harga');

        return response()->json([
            'items' => $items,
            'total' => $total,
            'total_formatted' => 'Rp ' . number_format($total, 0, ',', '.'),
            'count' => $items->count(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kambing_id' => 'required|exists:kambing,id',
        ]);

        $kambing = Kambing::findOrFail($validated['kambing_id']);

        if ($kambing->status !== 'tersedia') {
            return response()->json(['message' => 'Kambing sudah tidak tersedia.'], 422);
        }

        $exists = Keranjang::where('user_id', Auth::id())
            ->where('kambing_id', $validated['kambing_id'])
            ->exists();

        if ($exists) {
            return response()->json(['message' => 'Kambing sudah ada di keranjang.'], 422);
        }

        Keranjang::create([
            'user_id' => Auth::id(),
            'kambing_id' => $validated['kambing_id'],
        ]);

        $count = Keranjang::where('user_id', Auth::id())->count();

        return response()->json([
            'message' => 'Berhasil ditambahkan ke keranjang!',
            'count' => $count,
        ]);
    }

    public function destroy($id)
    {
        $item = Keranjang::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $item->delete();

        $count = Keranjang::where('user_id', Auth::id())->count();

        return response()->json([
            'message' => 'Item dihapus dari keranjang.',
            'count' => $count,
        ]);
    }

    public function count()
    {
        $count = Keranjang::where('user_id', Auth::id())->count();
        return response()->json(['count' => $count]);
    }
}
