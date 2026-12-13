<?php

namespace App\Http\Controllers;

use App\Models\Resep;
use App\Models\daftar_makanan;
use Illuminate\Http\Request;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        $query = Resep::with('foods')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
        }

        $recipes = $query->get();

        return view('recipes.index', compact('recipes'));
    }

    public function create()
    {
        $foods = daftar_makanan::orderBy('nama_makanan')->get();
        return view('recipes.create', compact('foods'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'porsi'       => 'required|integer|min:1',
            'waktu_masak' => 'required|integer|min:1',
            'deskripsi'   => 'nullable|string',
            'langkah'     => 'required|string',
            'makanan_id'  => 'nullable|array',
            'makanan_id.*'=> 'nullable|exists:makanans,id',
            'jumlah_gram' => 'nullable|array',
            'jumlah_gram.*'=> 'nullable|integer|min:1',
        ]);

        $resep = Resep::create([
            'user_id'     => auth()->id(),
            'nama'        => $validated['nama'],
            'porsi'       => $validated['porsi'],
            'waktu_masak' => $validated['waktu_masak'],
            'deskripsi'   => $validated['deskripsi'] ?? null,
            'langkah'     => $validated['langkah'],
        ]);

        $this->syncIngredients($resep, $request->makanan_id ?? [], $request->jumlah_gram ?? []);

        return redirect()->route('recipes.index')->with('success', 'Resep berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $recipe = Resep::with('foods')->findOrFail($id);
        return view('recipes.show', compact('recipe'));
    }

    public function edit(string $id)
    {
        $recipe = Resep::with('foods')->findOrFail($id);
        $foods = daftar_makanan::orderBy('nama_makanan')->get();
        return view('recipes.edit', compact('recipe', 'foods'));
    }

    public function update(Request $request, string $id)
    {
        $recipe = Resep::findOrFail($id);

        $validated = $request->validate([
            'nama'        => 'required|string|max:255',
            'porsi'       => 'required|integer|min:1',
            'waktu_masak' => 'required|integer|min:1',
            'deskripsi'   => 'nullable|string',
            'langkah'     => 'required|string',
            'makanan_id'  => 'nullable|array',
            'makanan_id.*'=> 'nullable|exists:makanans,id',
            'jumlah_gram' => 'nullable|array',
            'jumlah_gram.*'=> 'nullable|integer|min:1',
        ]);

        $recipe->update([
            'nama'        => $validated['nama'],
            'porsi'       => $validated['porsi'],
            'waktu_masak' => $validated['waktu_masak'],
            'deskripsi'   => $validated['deskripsi'] ?? null,
            'langkah'     => $validated['langkah'],
        ]);

        $this->syncIngredients($recipe, $request->makanan_id ?? [], $request->jumlah_gram ?? []);

        return redirect()->route('recipes.show', $recipe->id)->with('success', 'Resep berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $recipe = Resep::findOrFail($id);
        $recipe->delete();

        return redirect()->route('recipes.index')->with('success', 'Resep berhasil dihapus!');
    }

    private function syncIngredients(Resep $resep, array $makananIds, array $grams): void
    {
        $syncData = [];
        foreach ($makananIds as $index => $makananId) {
            if (!empty($makananId) && !empty($grams[$index])) {
                $syncData[$makananId] = ['jumlah_gram' => (int) $grams[$index]];
            }
        }
        $resep->foods()->sync($syncData);
    }
}
