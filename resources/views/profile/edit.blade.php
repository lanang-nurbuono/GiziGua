@extends('layoutss.dev')

@section('title', 'Profil Saya')

@section('content')
<div class="w-full mb-12">
    <h1 class="text-2xl font-bold mb-6">Profil Pengguna</h1>

    @if (session('success'))
        <div class="mb-6 p-3 rounded-xl bg-green-100 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="mb-6 p-3 rounded-xl bg-red-100 text-red-800 text-sm">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid gap-6 lg:grid-cols-3">
        {{-- Kolom Kiri: Kartu Identitas Pengguna --}}
        <div>
            <div class="bg-white rounded-2xl shadow p-6 text-center">
                <div class="w-20 h-20 rounded-full bg-green-600 text-white text-2xl font-bold
                            flex items-center justify-center mx-auto border-4 border-green-100">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <h2 class="mt-4 text-lg font-bold">{{ $user->name }}</h2>
                <p class="text-sm text-gray-500">{{ $user->email }}</p>
            </div>
        </div>

        {{-- Kolom Kanan: Form Edit Nama & Email --}}
        <div class="lg:col-span-2">
            <form method="POST" action="{{ route('profile.update') }}"
                  class="bg-white rounded-2xl shadow p-6 space-y-5">
                @csrf
                @method('PATCH')

                <h2 class="text-lg font-semibold border-b pb-2">Informasi Akun</h2>

                <div>
                    <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full border rounded-lg px-3 py-2">
                    @error('name')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium mb-1">Alamat Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full border rounded-lg px-3 py-2">
                    @error('email')
                        <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit" class="px-5 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
