@extends('layouts.app')

@section('content')

<div class="container-fluid px-4 py-4">

    <div class="mb-4">
        <h3 class="fw-bold">Daftar Makanan</h3>
        <p class="text-muted">
            Kelola dan lihat berbagai data makanan yang tersedia di GIZIGue.
        </p>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h5 class="fw-bold">Informasi Data Makanan</h5>

            <p class="text-muted mb-0">
                Halaman ini digunakan untuk mengelola data makanan.
                Pengguna dapat menambahkan makanan baru serta memperbarui
                informasi makanan yang sudah terdaftar.
            </p>
        </div>
    </div>


    <div class="card border-0 shadow-sm mx-auto" style="max-width: 1350px;">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">

            <h5 class="fw-bold mb-0">Tabel Daftar Makanan</h5>

            <a href="{{ route('makanan.create') }}" class="btn btn-success">
                + Tambah Makanan
            </a>

        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif


            <form action="{{ route('makanan.index') }}" method="GET" class="mb-3">
                <div class="input-group" style="max-width: 400px;">

                    <input type="text"
                        name="search"
                        class="form-control"
                        placeholder="Cari nama atau kode makanan..."
                        value="{{ request('search') }}">

                    <button type="submit" class="btn btn-primary">
                        Cari
                    </button>

                    <a href="{{ route('makanan.index') }}" class="btn btn-secondary">
                        Reset
                    </a>

                </div>
            </form>


            <div class="table-responsive mx-auto" style="max-width: 1250px; margin-top: 20px;">

                <table class="table table-bordered table-hover align-middle"
                       style="width: 100%; margin: auto;">

                    <thead class="table-success text-center">
                        <tr>
                            <th style="width: 8%;">Nomor</th>
                            <th style="width: 15%;">Kode</th>
                            <th style="width: 25%;">Nama</th>
                            <th style="width: 18%;">Warna</th>
                            <th style="width: 18%;">Rasa</th>
                            <th style="width: 16%;">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($makanans as $key => $makanan)

                        <tr>

                            <td class="text-center">
                                {{ $key + 1 }}
                            </td>

                            <td class="text-center">
                                {{ $makanan->kode_makanan }}
                            </td>

                            <td class="text-center">
                                {{ $makanan->nama_makanan }}
                            </td>

                            <td class="text-center">
                                {{ $makanan->warna_makanan }}
                            </td>

                            <td class="text-center">
                                {{ $makanan->rasa_makanan }}
                            </td>

                            <td class="text-center">

                                <a href="{{ route('makanan.edit', $makanan->id) }}"
                                   class="btn btn-warning btn-sm">
                                    Update
                                </a>

                                <form action="{{ route('makanan.destroy', $makanan->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                        @empty

                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Belum ada data makanan.
                            </td>
                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

@endsection