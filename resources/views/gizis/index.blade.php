@extends('layouts.app')

@section('title', 'Daftar Detail Gizi')

@section('content')
<h2>Daftar Detail Gizi</h2>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<a href="{{ route('gizis.create') }}"
   style="display:inline-block; background:#26734d; color:white; padding:10px 15px; text-decoration:none; border-radius:5px; margin-bottom:20px;">
    + Tambah Detail Gizi
</a>

<table class="table-bordered" style="width:100%; text-align:center;">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Makanan</th>
            <th>Kalori</th>
            <th>Protein</th>
            <th>Lemak</th>
            <th>Karbohidrat</th>
            <th>Serat</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @forelse($gizis as $gizi)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $gizi->makanan->nama_makanan ?? '-' }}</td>
                <td>{{ $gizi->kalori }} kkal</td>
                <td>{{ $gizi->protein }} g</td>
                <td>{{ $gizi->lemak }} g</td>
                <td>{{ $gizi->karbohidrat }} g</td>
                <td>{{ $gizi->serat }} g</td>
                <td>
                    <a href="{{ route('gizis.edit', $gizi->id) }}"
                       style="color:#198754; text-decoration:none; margin-right:15px;">
                        Edit
                    </a>

                    <form action="{{ route('gizis.destroy', $gizi->id) }}"
                          method="POST"
                          style="display:inline;">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                onclick="return confirm('Yakin ingin menghapus data ini?')"
                                style="background:none; border:none; padding:0; color:#0d6efd; cursor:pointer; font:inherit;">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">Belum ada data detail gizi.</td>
            </tr>
        @endforelse
    </tbody>
</table>
@endsection
