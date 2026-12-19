<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\AkunPerangkat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AkunController extends Controller
{
    public function index()
    {
        if (Auth::check()) {
            AkunPerangkat::ingat(Auth::id());
        }

        $ids = AkunPerangkat::daftar();
        $daftarAkun = User::whereIn('id', $ids)->get();

        return view('ganti-akun', compact('daftarAkun'));
    }

    public function ganti(Request $request)
    {
        $id = $request->input('id');

        if (empty($id)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        $userId = (int) $id;

        if (!in_array($userId, AkunPerangkat::daftar(), true) || !User::whereKey($userId)->exists()) {
            return back()->with('error', 'Akun tidak ditemukan di perangkat ini.');
        }

        Auth::loginUsingId($userId);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}