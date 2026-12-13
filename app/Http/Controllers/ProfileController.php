<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function edit()
    {
        // Ambil user yang sedang login, atau user pertama di database jika belum ada login
        $user = auth()->user() ?? User::first();

        // Fallback sementara jika tabel users masih kosong
        if (! $user) {
            $user = (object) [
                'id' => null,
                'name' => 'Pengguna GiziGua',
                'email' => 'user@gizigua.com',
            ];
        }

        return view('profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = auth()->user() ?? User::first();

        if (! $user) {
            return back()->with('error', 'Data pengguna belum tersedia di database.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $user->update($validated);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
