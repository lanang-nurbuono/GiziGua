@extends('layoutss.dev')

@section('title', 'Tambah Resep Baru')

@section('content')
<div class="w-full max-w-3xl mx-auto mb-12">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Tambah Resep Baru</h1>
        <a href="{{ route('recipes.index') }}" class="text-sm text-gray-600 hover:underline">&larr; Kembali ke Daftar</a>
    </div>

    @if ($errors->any())
        <div class="mb-4 p-3 bg-red-100 text-red-800 rounded-lg text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('recipes.store') }}" class="bg-white rounded-2xl shadow p-6 space-y-5">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Nama Resep</label>
            <input type="text" name="nama" value="{{ old('nama') }}" required placeholder="Contoh: Dada Ayam Panggang Madu"
                   class="w-full border rounded-lg px-3 py-2">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="block text-sm font-medium mb-1">Jumlah Porsi</label>
                <input type="number" name="porsi" value="{{ old('porsi', 1) }}" min="1" required
                       class="w-full border rounded-lg px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Waktu Masak (menit)</label>
                <input type="number" name="waktu_masak" value="{{ old('waktu_masak', 15) }}" min="1" required
                       class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Deskripsi Singkat (Opsional)</label>
            <textarea name="deskripsi" rows="2" placeholder="Penjelasan singkat tentang resep ini..."
                      class="w-full border rounded-lg px-3 py-2">{{ old('deskripsi') }}</textarea>
        </div>

        {{-- Daftar Bahan Makanan (Dinamis) --}}
        <div>
            <div class="flex items-center justify-between mb-2">
                <label class="block text-sm font-medium">Bahan Makanan</label>
                <button type="button" onclick="tambahBahan()"
                        class="text-xs px-3 py-1 bg-green-100 text-green-800 rounded-lg hover:bg-green-200">
                    + Tambah Baris Bahan
                </button>
            </div>

            <div id="daftar-bahan" class="space-y-2">
                <div class="flex gap-2 items-center baris-bahan">
                    <select name="makanan_id[]" class="w-full border rounded-lg px-3 py-2 text-sm">
                        <option value="">-- Pilih Bahan Makanan --</option>
                        @foreach ($foods as $food)
                            <option value="{{ $food->id }}">{{ $food->nama_makanan }} ({{ $food->kode_makanan }})</option>
                        @endforeach
                    </select>
                    <input type="number" name="jumlah_gram[]" placeholder="Gram" min="1"
                           class="w-32 border rounded-lg px-3 py-2 text-sm">
                    <button type="button" onclick="hapusBahan(this)"
                            class="px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg text-sm">Hapus</button>
                </div>
            </div>
            @if ($foods->isEmpty())
                <p class="text-xs text-amber-600 mt-1">Catatan: Data di menu Makanan masih kosong. Kamu tetap bisa menyimpan resep tanpa bahan terlebih dahulu.</p>
            @endif
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Langkah Pembuatan</label>
            <textarea name="langkah" rows="5" required placeholder="1. Siapkan bahan...&#10;2. Masak hingga matang..."
                      class="w-full border rounded-lg px-3 py-2">{{ old('langkah') }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('recipes.index') }}" class="px-4 py-2 border rounded-lg text-gray-700 hover:bg-gray-50">Batal</a>
            <button type="submit" class="px-5 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">Simpan Resep</button>
        </div>
    </form>
</div>

<script>
    function tambahBahan() {
        const container = document.getElementById('daftar-bahan');
        const barisPertama = container.querySelector('.baris-bahan');
        const barisBaru = barisPertama.cloneNode(true);
        barisBaru.querySelector('select').value = '';
        barisBaru.querySelector('input').value = '';
        container.appendChild(barisBaru);
    }

    function hapusBahan(btn) {
        const container = document.getElementById('daftar-bahan');
        if (container.querySelectorAll('.baris-bahan').length > 1) {
            btn.closest('.baris-bahan').remove();
        } else {
            const baris = btn.closest('.baris-bahan');
            baris.querySelector('select').value = '';
            baris.querySelector('input').value = '';
        }
    }
</script>
@endsection
