<?php

namespace App\Http\Controllers;

use App\Models\daftar_makanan;
use Illuminate\Http\Request;

class DaftarController extends Controller
{
    public function index()
    {
        $search = request('search');

        $makanans = daftar_makanan::query()
            ->when($search, function ($query) use ($search) {
                $query->where('nama_makanan', 'like', "%{$search}%")
                    ->orWhere('kode_makanan', 'like', "%{$search}%");
            })
            ->get();

        return view('makanan.index', compact('makanans'));
    }

    public function destroy($id)
    {
        $makanan = daftar_makanan::findOrFail($id);
        $makanan->delete();

        return redirect()->route('makanan.index')
            ->with('success', 'Data makanan berhasil dihapus!');
    }

    public function create()
    {
        return view('makanan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_makanan' => 'required|unique:makanans,kode_makanan',
            'nama_makanan' => 'required',
            'warna_makanan' => 'required',
            'rasa_makanan' => 'required',
        ]);

        daftar_makanan::create($request->all());

        return redirect()->route('makanan.index')
            ->with('success', 'Data makanan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $makanan = daftar_makanan::findOrFail($id);

        return view('makanan.edit', compact('makanan'));
    }

    public function update(Request $request, $id)
    {
        $makanan = daftar_makanan::findOrFail($id);

        $request->validate([
            'kode_makanan' => 'required|unique:makanans,kode_makanan,' . $id,
            'nama_makanan' => 'required',
            'warna_makanan' => 'required',
            'rasa_makanan' => 'required',
        ]);

        $makanan->update($request->all());

        return redirect()->route('makanan.index')
            ->with('success', 'Data makanan berhasil diperbarui!');
    }


}