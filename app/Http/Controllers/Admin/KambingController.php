<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kambing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KambingController extends Controller
{
    public function index(Request $request)
    {
        $query = Kambing::query();

        if ($request->filled('search')) {
            $query->where('jenis', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kambing = $query->latest()->paginate(10);

        return view('admin.kambing.index', compact('kambing'));
    }

    public function create()
    {
        return view('admin.kambing.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|string|max:255',
            'berat' => 'required|numeric|min:0',
            'umur' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:tersedia,terjual',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('kambing', 'public');
        }

        Kambing::create($validated);

        return redirect()->route('admin.kambing.index')
            ->with('success', 'Data kambing berhasil ditambahkan!');
    }

    public function edit(Kambing $kambing)
    {
        return view('admin.kambing.edit', compact('kambing'));
    }

    public function update(Request $request, Kambing $kambing)
    {
        $validated = $request->validate([
            'jenis' => 'required|string|max:255',
            'berat' => 'required|numeric|min:0',
            'umur' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:tersedia,terjual',
        ]);

        if ($request->hasFile('foto')) {
            // Delete old photo
            if ($kambing->foto) {
                Storage::disk('public')->delete($kambing->foto);
            }
            $validated['foto'] = $request->file('foto')->store('kambing', 'public');
        }

        $kambing->update($validated);

        return redirect()->route('admin.kambing.index')
            ->with('success', 'Data kambing berhasil diperbarui!');
    }

    public function destroy(Kambing $kambing)
    {
        if ($kambing->foto) {
            Storage::disk('public')->delete($kambing->foto);
        }

        $kambing->delete();

        return redirect()->route('admin.kambing.index')
            ->with('success', 'Data kambing berhasil dihapus!');
    }
}
