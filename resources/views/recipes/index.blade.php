@extends('layouts.app')

@section('title', 'Daftar Resep')

@section('content')
<div class="w-full mb-12">
    <div class="flex items-center justify-between mb-6" style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
        <h1 class="text-2xl font-bold" style="margin: 0; font-size: 24px;">Daftar Resep</h1>
        <a href="{{ route('recipes.create') }}"
           class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700"
           style="background-color: #26734d; color: #ffffff; padding: 10px 18px; border-radius: 6px; text-decoration: none; font-weight: bold; display: inline-block;">
           + Tambah Resep
        </a>
    </div>

    @if (session('success'))
        <div class="mb-4 p-3 bg-green-100 text-green-800 rounded-lg" style="background: #dcfce7; color: #166534; padding: 12px; border-radius: 6px; margin-bottom: 16px;">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('recipes.index') }}" class="mb-4 flex gap-2" style="display: flex; gap: 8px; margin-bottom: 20px;">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau deskripsi resep..."
               class="border rounded-lg px-3 py-2 w-full max-w-sm"
               style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 6px; width: 300px;">
        <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded-lg hover:bg-gray-900"
                style="background-color: #333; color: #fff; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer;">
            Cari
        </button>
        @if (request('search'))
            <a href="{{ route('recipes.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300"
               style="background-color: #e5e7eb; color: #374151; padding: 8px 16px; border-radius: 6px; text-decoration: none;">
               Reset
            </a>
        @endif
    </form>

    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="w-full text-left text-sm" style="width: 100%; border-collapse: collapse;">
            <thead class="bg-gray-100 text-gray-600" style="background-color: #f3f4f6;">
                <tr>
                    <th class="p-3" style="padding: 12px; text-align: left;">Nama Resep</th>
                    <th class="p-3" style="padding: 12px; text-align: left;">Porsi</th>
                    <th class="p-3" style="padding: 12px; text-align: left;">Waktu Masak</th>
                    <th class="p-3" style="padding: 12px; text-align: left;">Bahan Digunakan</th>
                    <th class="p-3" style="padding: 12px; text-align: left;">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($recipes as $recipe)
                <tr class="border-t hover:bg-gray-50" style="border-top: 1px solid #e5e7eb;">
                    <td class="p-3 font-medium" style="padding: 12px;">{{ $recipe->nama }}</td>
                    <td class="p-3" style="padding: 12px;">{{ $recipe->porsi }} porsi</td>
                    <td class="p-3" style="padding: 12px;">{{ $recipe->waktu_masak }} menit</td>
                    <td class="p-3" style="padding: 12px;">{{ $recipe->foods->count() }} bahan ({{ $recipe->foods->sum('pivot.jumlah_gram') }} gr)</td>
                    <td class="p-3 flex gap-3" style="padding: 12px; display: flex; gap: 12px;">
                        <a href="{{ route('recipes.show', $recipe->id) }}" class="text-blue-600 hover:underline">Lihat</a>
                        <a href="{{ route('recipes.edit', $recipe->id) }}" class="text-yellow-600 hover:underline">Ubah</a>
                        <form method="POST" action="{{ route('recipes.destroy', $recipe->id) }}"
                              onsubmit="return confirm('Hapus resep ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline" style="background: none; border: none; color: #dc2626; cursor: pointer; padding: 0;">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="p-6 text-center text-gray-500" style="padding: 24px; text-align: center; color: #6b7280;">Belum ada resep yang tersimpan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
