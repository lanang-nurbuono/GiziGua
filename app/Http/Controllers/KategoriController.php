<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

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
        'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $foto = $request->file('gambar');
    unset($data['gambar']);

    if ($foto) {
        $path = $foto->store('makanan', 'public');

        if ($path === false) {
            throw ValidationException::withMessages([
                'gambar' => 'Foto gagal disimpan. Coba unggah lagi.',
            ]);
        }

        $data['gambar'] = $path;
    }

    try {
        $kategori->makanans()->create($data);
    } catch (\Throwable $exception) {
        if (isset($data['gambar'])) {
            Storage::disk('public')->delete($data['gambar']);
        }

        throw $exception;
    }

    return redirect()->route('kategori.show', $kategori)
        ->with('success', 'Makanan berhasil disimpan.');
}
public function destroyMakanan(Kategori $kategori, int $makanan)
{
    $item = $kategori->makanans()->findOrFail($makanan);
$item->delete();

if ($item->gambar) {
    Storage::disk('public')->delete($item->gambar);
}

    return redirect()->route('kategori.show', $kategori)
        ->with('success', 'Makanan berhasil dihapus.');
}

public function editMakanan(Kategori $kategori, int $makanan)
{
    $item = $kategori->makanans()->findOrFail($makanan);

    return view('kategori.edit-makanan', compact('kategori', 'item'));
}

public function updateMakanan(Request $request, Kategori $kategori, int $makanan)
{
    $item = $kategori->makanans()->findOrFail($makanan);

    $data = $request->validate([
        'kode_makanan' => [
            'required',
            'string',
            'max:255',
            Rule::unique('makanans', 'kode_makanan')->ignore($item),
        ],
        'nama_makanan' => ['required', 'string', 'max:255'],
        'warna_makanan' => ['required', 'string', 'max:255'],
        'rasa_makanan' => ['required', 'in:Manis,Asin,Pedas,Asam,Pahit,Gurih'],
        'deskripsi' => ['required', 'string', 'max:2000'],
        'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    ]);

    $gambarLama = $item->gambar;
    $gambarBaru = null;
    unset($data['gambar']);

    if ($request->hasFile('gambar')) {
        $gambarBaru = $request->file('gambar')->store('makanan', 'public');

        if ($gambarBaru === false) {
            throw ValidationException::withMessages([
                'gambar' => 'Foto gagal disimpan. Coba unggah lagi.',
            ]);
        }

        $data['gambar'] = $gambarBaru;
    }

    try {
        $item->update($data);
    } catch (\Throwable $exception) {
        if ($gambarBaru) {
            Storage::disk('public')->delete($gambarBaru);
        }

        throw $exception;
    }

    if ($gambarBaru && $gambarLama) {
        Storage::disk('public')->delete($gambarLama);
    }

    return redirect()->route('kategori.show', $kategori)
        ->with('success', 'Makanan berhasil diperbarui.');
}
}