<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::whereNotNull('nama_kategori')
            ->orderBy('nama_kategori')
            ->get();

        return view('kategori.index', [
            'kategoris' => $kategoris,
            'kategoriEdit' => null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100', 'unique:kategoris,nama_kategori'],
        ]);

        Kategori::create($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(Kategori $kategori)
    {
        $kategoris = Kategori::whereNotNull('nama_kategori')
            ->orderBy('nama_kategori')
            ->get();

        return view('kategori.index', [
            'kategoris' => $kategoris,
            'kategoriEdit' => $kategori,
        ]);
    }

    public function update(Request $request, Kategori $kategori)
    {
        $data = $request->validate([
            'nama_kategori' => [
                'required',
                'string',
                'max:100',
                Rule::unique('kategoris', 'nama_kategori')->ignore($kategori),
            ],
        ]);

        $kategori->update($data);

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Kategori $kategori)
    {
        $kategori->delete();

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }

    public function show(Request $request, Kategori $kategori)
{
    $kataKunci = trim($request->string('q')->toString());

    $query = $kategori->makanans();

    if ($kataKunci !== '') {
        $query->whereLike('nama_makanan', '%' . $kataKunci . '%');
    }

    $makanans = $query->orderBy('nama_makanan')->get();

    return view('kategori.show', compact('kategori', 'makanans', 'kataKunci'));
}

public function storeMakanan(Request $request, Kategori $kategori)
{
    $data = $request->validate([
        'kode_makanan' => ['required', 'string', 'max:255', 'unique:makanans,kode_makanan'],
        'nama_makanan' => ['required', 'string', 'max:255'],
        'warna_makanan' => ['required', 'string', 'max:255'],
        'rasa_makanan' => ['required', 'string', 'in:Manis,Asin,Pedas,Asam,Pahit,Gurih'],
        'deskripsi' => ['required', 'string', 'max:2000'],
    ]);

    $kategori->makanans()->create($data);

    return redirect()->route('kategori.show', $kategori)
        ->with('success', 'Makanan berhasil disimpan.');
}
public function destroyMakanan(Kategori $kategori, int $makanan)
{
    $kategori->makanans()->findOrFail($makanan)->delete();

    return redirect()->route('kategori.show', $kategori)
        ->with('success', 'Makanan berhasil dihapus.');
}
}