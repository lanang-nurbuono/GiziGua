@extends('layoutss.dev')

@section('title', $recipe->nama)

@section('content')
<div class="w-full max-w-3xl mx-auto mb-12">
    <div class="flex items-center justify-between mb-6">
        <a href="{{ route('recipes.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali ke Daftar Resep</a>
        <div class="flex gap-2">
            <a href="{{ route('recipes.edit', $recipe->id) }}"
               class="px-4 py-2 bg-yellow-500 text-white rounded-lg text-sm hover:bg-yellow-600">Ubah Resep</a>
            <form method="POST" action="{{ route('recipes.destroy', $recipe->id) }}"
                  onsubmit="return confirm('Hapus resep ini?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm hover:bg-red-700">Hapus</button>
            </form>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-2xl shadow p-6 space-y-6">
        <div>
            <h1 class="text-2xl font-bold">{{ $recipe->nama }}</h1>
            @if ($recipe->deskripsi)
                <p class="text-gray-600 mt-2">{{ $recipe->deskripsi }}</p>
            @endif

            <div class="flex gap-4 mt-4 text-sm">
                <span class="px-3 py-1 rounded-full bg-green-100 text-green-800 font-medium">
                    Porsi: {{ $recipe->porsi }} orang
                </span>
                <span class="px-3 py-1 rounded-full bg-gray-100 text-gray-800 font-medium">
                    Waktu Masak: {{ $recipe->waktu_masak }} menit
                </span>
            </div>
        </div>

        <div class="border-t pt-4">
            <h2 class="text-lg font-semibold mb-3">Bahan-Bahan</h2>
            @if ($recipe->foods->isNotEmpty())
                <ul class="divide-y text-sm border rounded-xl overflow-hidden">
                    @foreach ($recipe->foods as $food)
                        <li class="p-3 flex justify-between items-center bg-gray-50">
                            <div>
                                <span class="font-medium">{{ $food->nama_makanan }}</span>
                                <span class="text-xs text-gray-500 ml-2">({{ $food->rasa_makanan }}, {{ $food->warna_makanan }})</span>
                            </div>
                            <span class="font-semibold text-green-700">{{ $food->pivot->jumlah_gram }} gram</span>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-sm text-gray-500">Belum ada bahan makanan yang ditambahkan pada resep ini.</p>
            @endif
        </div>

        <div class="border-t pt-4">
            <h2 class="text-lg font-semibold mb-3">Langkah Pembuatan</h2>
            <div class="text-sm text-gray-800 whitespace-pre-line leading-relaxed bg-gray-50 p-4 rounded-xl border">{{ $recipe->langkah }}</div>
        </div>
    </div>
</div>
@endsection
