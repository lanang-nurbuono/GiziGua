@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Tambah Makanan</h3>
        <p class="text-muted">
            Masukkan informasi makanan baru ke dalam database GIZIGue.
        </p>
    </div>

    <div class="card border-0 shadow-sm">

        <div class="card-header bg-success text-white py-3">
            <h5 class="fw-bold mb-0">Form Tambah Makanan</h5>
        </div>

        <div class="card-body p-4 bg-light">

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('makanan.store') }}" method="POST">

                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Kode Makanan
                    </label>

                    <input type="text"
                           name="kode_makanan"
                           class="form-control"
                           placeholder="Contoh: MK001"
                           value="{{ old('kode_makanan') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Nama Makanan
                    </label>

                    <input type="text"
                           name="nama_makanan"
                           class="form-control"
                           placeholder="Masukkan nama makanan"
                           value="{{ old('nama_makanan') }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Warna Makanan
                    </label>

                    <input type="text"
                           name="warna_makanan"
                           class="form-control"
                           placeholder="Contoh: Cokelat"
                           value="{{ old('warna_makanan') }}"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Rasa Makanan
                    </label>

                    <select name="rasa_makanan" class="form-select" required>

                        <option value="">Pilih Rasa Makanan</option>

                        <option value="Manis">Manis</option>
                        <option value="Asin">Asin</option>
                        <option value="Pedas">Pedas</option>
                        <option value="Asam">Asam</option>
                        <option value="Pahit">Pahit</option>
                        <option value="Gurih">Gurih</option>

                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('makanan.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-success">
                        Simpan Makanan
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection