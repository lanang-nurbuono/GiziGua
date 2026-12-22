@extends('layouts.app')

@section('content')

    <div class="my-3 grid items-center gap-3 sm:grid-cols-[1fr_auto_1fr]">
    <h1 class="text-center text-2xl font-bold sm:col-start-2">
        {{ $kategori->nama_kategori }}
    </h1>

    <button type="button"
            id="tombol-tambah-makanan"
            aria-controls="panel-tambah-makanan"
            aria-expanded="{{ $errors->any() ? 'true' : 'false' }}"
            class="justify-self-end rounded bg-green-700 px-4 py-2 text-white">
        + Tambah Makanan
    </button>
</div>

    @if (session('success'))
        <p class="mb-3 text-green-700" role="status">{{ session('success') }}</p>
    @endif

    <h2 class="mb-2 text-lg font-semibold">Daftar makanan</h2>
<form method="GET" action="{{ route('kategori.show', $kategori) }}"
      class="mb-4 flex flex-wrap items-end gap-2">
    <div>
        <label for="cari-makanan" class="block">Cari nama makanan</label>
        <input id="cari-makanan" name="q" type="search"
               value="{{ $kataKunci }}" placeholder=""
               class="rounded border px-3 py-2">
    </div>

    <button type="submit" class="rounded bg-green-700 px-4 py-2 text-white">
        Cari
    </button>

    @if ($kataKunci !== '')
        <a href="{{ route('kategori.show', $kategori) }}" class="px-2 py-2 underline">
            Reset
        </a>
    @endif
</form>
    @forelse ($makanans as $makanan)
       <article class="mb-3 rounded border bg-white p-3">
    @if ($makanan->gambar)
        <img src="{{ asset('storage/' . $makanan->gambar) }}"
             alt="{{ $makanan->nama_makanan }}"
             class="mb-3 max-h-48 w-full max-w-xs rounded object-cover">
    @endif

    <h3 class="font-bold">{{ $makanan->nama_makanan }}</h3>
    <p class="whitespace-pre-line">{{ $makanan->deskripsi }}</p>

    <form method="POST"
          action="{{ route('kategori.makanan.destroy', [$kategori, $makanan]) }}"
          onsubmit="return confirm('Hapus makanan ini dari daftar?')">
        @csrf
        @method('DELETE')

        <button type="submit" class="mt-2 text-red-700 underline">
            Hapus
        </button>
        <a href="{{ route('kategori.makanan.edit', [$kategori, $makanan]) }}"
   class="mt-2 inline-block text-green-700 underline">
    Edit
</a>
    </form>
</article>
    @empty
    @if ($kataKunci !== '')
        <p>Tidak ada makanan yang cocok dengan “{{ $kataKunci }}” di kategori ini.</p>
    @else
        <p>Belum ada makanan di kategori ini.</p>
    @endif
@endforelse

<div id="panel-tambah-makanan" @if (!$errors->any()) hidden @endif>
   <form method="POST"
      action="{{ route('kategori.makanan.store', $kategori) }}"
      enctype="multipart/form-data"
      class="mt-5 space-y-3 rounded border bg-white p-4">
    @csrf
         
        <h2 class="text-lg font-semibold">Tambah makanan</h2>

        @if ($errors->any())
            <ul class="text-red-700" role="alert">
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        @endif

        <label class="block">
            Kode makanan
            <input name="kode_makanan" value="{{ old('kode_makanan') }}"
                   placeholder="Contoh: SYR001" maxlength="255" required
                   class="block w-full rounded border p-2">
        </label>

        <label class="block">
            Nama makanan
            <input name="nama_makanan" value="{{ old('nama_makanan') }}"
                   maxlength="255" required class="block w-full rounded border p-2">
        </label>

        <label class="block">
            Warna makanan
            <input name="warna_makanan" value="{{ old('warna_makanan') }}"
                   maxlength="255" required class="block w-full rounded border p-2">
        </label>

        <label class="block">
            Rasa makanan
            <select name="rasa_makanan" required class="block w-full rounded border p-2">
                <option value="">Pilih rasa</option>
                @foreach (['Manis', 'Asin', 'Pedas', 'Asam', 'Pahit', 'Gurih'] as $rasa)
                    <option value="{{ $rasa }}" @selected(old('rasa_makanan') === $rasa)>
                        {{ $rasa }}
                    </option>
                @endforeach
            </select>
        </label>

        <label class="block">
            Penjelasan
            <textarea name="deskripsi" rows="3" maxlength="2000" required
                      class="block w-full rounded border p-2">{{ old('deskripsi') }}</textarea>
        </label>

<label for="gambar-makanan" class="block">Foto makanan (opsional)</label>
<input id="gambar-makanan" name="gambar" type="file"
       accept="image/jpeg,image/png,image/webp"
       class="block w-full rounded border p-2">

        <button type="submit" class="rounded bg-green-700 px-4 py-2 text-white">
            Simpan makanan
        </button>


    </form>
</div>
<script>
    const tombolTambah = document.getElementById('tombol-tambah-makanan');
    const panelTambah = document.getElementById('panel-tambah-makanan');

    tombolTambah.addEventListener('click', () => {
        panelTambah.hidden = !panelTambah.hidden;
        tombolTambah.setAttribute('aria-expanded', String(!panelTambah.hidden));

        if (!panelTambah.hidden) {
            panelTambah.querySelector('[name="kode_makanan"]')?.focus();
        }
    });
</script>
@endsection