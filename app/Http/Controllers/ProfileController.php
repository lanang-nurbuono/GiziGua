<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        // Ambil user pertama, atau otomatis buat jika tabel users masih kosong
        $user = User::firstOrCreate(
            ['id' => 1],
            [
                'name'     => 'Pengguna GiziGua',
                'email'    => 'user@gizigua.com',
                'password' => Hash::make('password123'),
            ]
        );

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = User::firstOrFail();

        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return redirect()->route('profile.edit')->with('success', 'Profil berhasil diperbarui!');
    }
}
