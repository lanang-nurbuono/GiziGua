@extends('layouts.app')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">Kategori Makanan</h1>

    @if (session('success'))
        <p class="mb-4 text-green-700" role="status">{{ session('success') }}</p>
    @endif

    <form method="POST"
          action="{{ $kategoriEdit
              ? route('kategori.update', $kategoriEdit)
              : route('kategori.store') }}"
          class="mb-6 rounded border p-4">
        @csrf

        @if ($kategoriEdit)
            @method('PUT')
        @endif

        <h2 class="mb-2 font-semibold">
            {{ $kategoriEdit ? 'Edit kategori' : 'Tambah kategori' }}
        </h2>

        <label for="nama_kategori" class="block">Nama kategori</label>
        <input id="nama_kategori" name="nama_kategori" type="text"
               value="{{ old('nama_kategori', $kategoriEdit?->nama_kategori) }}"
               placeholder="Contoh: Sayuran"
               maxlength="100" required
               class="my-2 rounded border px-3 py-2">

        @error('nama_kategori')
            <p class="mb-2 text-red-700">{{ $message }}</p>
        @enderror

        <button type="submit" class="rounded bg-green-700 px-3 py-2 text-white">
            Simpan
        </button>

        @if ($kategoriEdit)
            <a href="{{ route('kategori.index') }}" class="ml-2 underline">Batal</a>
        @endif
    </form>

    <h2 class="mb-2 font-semibold">Daftar kategori</h2>

    <ul>
        @forelse ($kategoris as $kategori)
            <li class="flex flex-wrap items-center gap-3 border-b py-2">
                <span class="mr-auto">{{ $kategori->nama_kategori }}</span>

                <a href="{{ route('kategori.edit', $kategori) }}" class="underline">
                    Edit
                </a>

                <form method="POST" action="{{ route('kategori.destroy', $kategori) }}"
                      onsubmit="return confirm('Hapus kategori ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-700">Hapus</button>
                </form>
            </li>
        @empty
            <li>Belum ada kategori. Tambahkan kategori dari formulir di atas.</li>
        @endforelse
    </ul>
@endsection