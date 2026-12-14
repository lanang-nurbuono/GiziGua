@extends('layouts.app')

@section('title', 'Edit Detail Gizi')

@section('content')
<h2>Edit Detail Gizi</h2>

<form action="{{ route('gizis.update', $gizi->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div style="margin-bottom:15px;">
        <label>Nama Makanan</label><br>
        <select name="makanan_id" required style="width:100%; padding:10px;">
            @foreach($makanans as $makanan)
                <option value="{{ $makanan->id }}"
                    {{ old('makanan_id', $gizi->makanan_id) == $makanan->id ? 'selected' : '' }}>
                    {{ $makanan->nama_makanan }}
                </option>
            @endforeach
        </select>
        @error('makanan_id')
            <p style="color:red;">{{ $message }}</p>
        @enderror
    </div>

    @foreach([
        'kalori' => 'Kalori (kkal)',
        'protein' => 'Protein (gram)',
        'lemak' => 'Lemak (gram)',
        'karbohidrat' => 'Karbohidrat (gram)',
        'serat' => 'Serat (gram)'
    ] as $field => $label)
        <div style="margin-bottom:15px;">
            <label>{{ $label }}</label><br>
            <input type="number"
                   name="{{ $field }}"
                   step="0.01"
                   min="0"
                   value="{{ old($field, $gizi->$field) }}"
                   required
                   style="width:100%; padding:10px;">
            @error($field)
                <p style="color:red;">{{ $message }}</p>
            @enderror
        </div>
    @endforeach

    <button type="submit" style="background:#26734d; color:white; padding:10px 20px; border:0; border-radius:5px;">
        Update
    </button>

    <a href="{{ route('gizis.index') }}">Kembali</a>
</form>
@endsection
