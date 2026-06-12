<?php

namespace App\Http\Controllers;

use App\Models\Kambing;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    public function index(Request $request)
    {
        $query = Kambing::query();

        if ($request->filled('search')) {
            $query->where('jenis', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('harga_min')) {
            $query->where('harga', '>=', $request->harga_min);
        }

        if ($request->filled('harga_max')) {
            $query->where('harga', '<=', $request->harga_max);
        }

        if ($request->filled('berat_min')) {
            $query->where('berat', '>=', $request->berat_min);
        }

        if ($request->filled('berat_max')) {
            $query->where('berat', '<=', $request->berat_max);
        }

        $kambing = $query->latest()->paginate(12);
        $jenisList = Kambing::select('jenis')->distinct()->pluck('jenis');

        return view('katalog.index', compact('kambing', 'jenisList'));
    }

    public function show(Kambing $kambing)
    {
        $kambingLainnya = Kambing::where('id', '!=', $kambing->id)
            ->where('status', 'tersedia')
            ->take(4)
            ->get();

        return view('katalog.show', compact('kambing', 'kambingLainnya'));
    }
}
