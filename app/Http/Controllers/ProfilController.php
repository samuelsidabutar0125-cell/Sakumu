<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

/** Data pribadi: lihat profil dan ganti avatar bawaan. */
class ProfilController extends Controller
{
    /** Avatar bawaan (file ada di public/assets/) */
    public const AVATAR = ['profil6.png', 'profil7.png', 'profil8.png', 'profil9.png'];

    public function show()
    {
        return view('profil', [
            'user' => Auth::user(),
            'daftarAvatar' => self::AVATAR,
        ]);
    }

    public function updateAvatar(Request $request)
    {
        $data = $request->validate([
            'avatar' => ['required', Rule::in(self::AVATAR)],
        ], [
            'avatar.required' => 'Pilih salah satu avatar terlebih dahulu!',
            'avatar.in' => 'Avatar tidak tersedia.',
        ]);

        $user = Auth::user();
        $user->avatar = $data['avatar'];
        $user->save();

        return back()->with('sukses', 'Foto profil berhasil diperbarui!');
    }
}
