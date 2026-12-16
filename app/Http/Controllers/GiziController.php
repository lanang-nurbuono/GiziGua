<?php

namespace App\Http\Controllers;
use App\Models\Gizi;
use App\Models\daftar_makanan;
use Illuminate\Http\Request;

class GiziController extends Controller
{
    public function index()
    {
        $gizis = Gizi::with('makanan')->latest()->get();

        return view('gizis.index', compact('gizis'));
    }

    public function create()
    {
        $makanans = daftar_makanan::orderBy('nama_makanan')->get();

        return view('gizis.create', compact('makanans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'makanan_id' => 'required|exists:makanans,id|unique:gizis,makanan_id',
            'kalori' => 'required|numeric|min:0',
            'protein' => 'required|numeric|min:0',
            'lemak' => 'required|numeric|min:0',
            'karbohidrat' => 'required|numeric|min:0',
            'serat' => 'required|numeric|min:0',
        ]);

        Gizi::create($validated);

        return redirect()->route('gizis.index')
            ->with('success', 'Detail gizi berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $gizi = Gizi::findOrFail($id);
        $makanans = daftar_makanan::orderBy('nama_makanan')->get();

        return view('gizis.edit', compact('gizi', 'makanans'));
    }

    public function update(Request $request, string $id)
    {
        $gizi = Gizi::findOrFail($id);

        $validated = $request->validate([
            'makanan_id' => 'required|exists:makanans,id|unique:gizis,makanan_id,' . $id,
            'kalori' => 'required|numeric|min:0',
            'protein' => 'required|numeric|min:0',
            'lemak' => 'required|numeric|min:0',
            'karbohidrat' => 'required|numeric|min:0',
            'serat' => 'required|numeric|min:0',
        ]);

        $gizi->update($validated);

        return redirect()->route('gizis.index')
            ->with('success', 'Detail gizi berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $gizi = Gizi::findOrFail($id);
        $gizi->delete();

        return redirect()->route('gizis.index')
            ->with('success', 'Detail gizi berhasil dihapus!');
    }
}
