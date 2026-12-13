@extends('layoutss.dev')

@section('title', 'Daftar Resep')

@section('content')
<div class="w-full mb-12">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Daftar Resep</h1>
        <a href="{{ route('recipes.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">+ Tambah Resep</a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('recipes.index') }}" class="mb-4 flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau deskripsi resep..."
               class="border rounded-lg px-3 py-2 w-full max-w-sm">
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900">Cari</button>
        @if (request('search'))
            <a href="{{ route('recipes.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">Reset</a>
        @endif
    </form>

    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-100 text-gray-600">
                <tr>
                    <th class="p-3">Nama Resep</th>
                    <th class="p-3">Porsi</th>
                    <th class="p-3">Waktu Masak</th>
                    <th class="p-3">Bahan Digunakan</th>
                    <th class="p-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($recipes as $recipe)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3 font-medium">{{ $recipe->nama }}</td>
                    <td class="p-3">{{ $recipe->porsi }} porsi</td>
                    <td class="p-3">{{ $recipe->waktu_masak }} menit</td>
                    <td class="p-3">{{ $recipe->foods->count() }} bahan ({{ $recipe->foods->sum('pivot.jumlah_gram') }} gr)</td>
                    <td class="p-3 flex gap-3">
                        <a href="{{ route('recipes.show', $recipe->id) }}" class="text-blue-600 hover:underline">Lihat</a>
                        <a href="{{ route('recipes.edit', $recipe->id) }}" class="text-yellow-600 hover:underline">Ubah</a>
                        <form method="POST" action="{{ route('recipes.destroy', $recipe->id) }}"
                              onsubmit="return confirm('Hapus resep ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-6 text-center text-gray-500">Belum ada resep yang tersimpan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection