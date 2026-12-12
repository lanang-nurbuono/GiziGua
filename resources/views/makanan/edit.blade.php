@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    <h3 class="fw-bold mb-4">Update Data Makanan</h3>

    <div class="card border-0 shadow-sm">

        <div class="card-body p-4">

            <form action="{{ route('makanan.update', $makanan->id) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Kode Makanan</label>

                    <input type="text"
                           name="kode_makanan"
                           class="form-control"
                           value="{{ old('kode_makanan', $makanan->kode) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Makanan</label>

                    <input type="text"
                           name="nama_makanan"
                           class="form-control"
                           value="{{ old('nama_makanan', $makanan->nama) }}"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Warna Makanan</label>

                    <input type="text"
                           name="warna_makanan"
                           class="form-control"
                           value="{{ old('warna_makanan', $makanan->warna) }}"
                           required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Rasa Makanan</label>

                    <select name="rasa_makanan" class="form-select" required>

                        @foreach(['Manis', 'Asin', 'Pedas', 'Asam', 'Pahit', 'Gurih'] as $rasa)

                            <option value="{{ $rasa }}"
                                {{ $makanan->rasa_makanan == $rasa ? 'selected' : '' }}>
                                {{ $rasa }}
                            </option>

                        @endforeach

                    </select>
                </div>

                <div class="d-flex justify-content-end gap-2">

                    <a href="{{ route('makanan.index') }}"
                       class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-warning">
                        Update Data
                    </button>

                </div>

            </form>

        </div>
    </div>

</div>

@endsection