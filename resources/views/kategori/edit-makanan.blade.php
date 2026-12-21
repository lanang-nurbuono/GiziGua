@extends('layouts.app')

@section('content')
    <h1 class="mb-4 text-2xl font-bold">
        Edit makanan di {{ $kategori->nama_kategori }}
    </h1>

    @if ($errors->any())
        <ul class="mb-4 text-red-700" role="alert">
            @foreach ($errors->all() as $pesan)
                <li>{{ $pesan }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST"
          action="{{ route('kategori.makanan.update', [$kategori, $item]) }}"
          enctype="multipart/form-data"
          class="space-y-3 rounded border bg-white p-4">
        @csrf
        @method('PUT')

        <label class="block">
            Kode makanan
            <input name="kode_makanan"
                   value="{{ old('kode_makanan', $item->kode_makanan) }}"
                   maxlength="255" required class="block w-full rounded border p-2">
        </label>

        <label class="block">
            Nama makanan
            <input name="nama_makanan"
                   value="{{ old('nama_makanan', $item->nama_makanan) }}"
                   maxlength="255" required class="block w-full rounded border p-2">
        </label>

        <label class="block">
            Warna makanan
            <input name="warna_makanan"
                   value="{{ old('warna_makanan', $item->warna_makanan) }}"
                   maxlength="255" required class="block w-full rounded border p-2">
        </label>

        <label class="block">
            Rasa makanan
            <select name="rasa_makanan" required class="block w-full rounded border p-2">
                @foreach (['Manis', 'Asin', 'Pedas', 'Asam', 'Pahit', 'Gurih'] as $rasa)
                    <option value="{{ $rasa }}"
                            @selected(old('rasa_makanan', $item->rasa_makanan) === $rasa)>
                        {{ $rasa }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="block">
            Penjelasan
            <textarea name="deskripsi" rows="4" maxlength="2000" required
                      class="block w-full rounded border p-2">{{ old('deskripsi', $item->deskripsi) }}</textarea>
        </label>

        @if ($item->gambar)
            <img src="{{ asset('storage/' . $item->gambar) }}"
                 alt="{{ $item->nama_makanan }}"
                 class="max-h-48 max-w-full rounded">
        @endif

        <label class="block">
            Foto baru (opsional)
            <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp"
                   class="block w-full rounded border p-2">
        </label>

        <button type="submit" class="rounded bg-green-700 px-4 py-2 text-white">
            Simpan perubahan
        </button>

        <a href="{{ route('kategori.show', $kategori) }}" class="ml-2 underline">
            Batal
        </a>
    </form>
@endsection