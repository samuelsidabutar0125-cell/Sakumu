<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // ---------- DAFTAR ----------
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Email selalu disimpan huruf kecil, sama seperti di frontend.
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            // minimal 8 karakter dan mengandung minimal satu simbol
            'password' => ['required', 'string', 'min:8', 'regex:/[!@#$%^&*()_+{}\[\]?<>.,;:\'|~`\-]/'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.regex' => 'Kata sandi harus mengandung setidaknya satu simbol.',
        ]);

        // Password otomatis di-hash oleh Laravel (cast "hashed" pada model User).
        $user = User::create($data);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('saldo.create')
            ->with('sukses', 'Akun berhasil dibuat! Silakan masukkan saldo awalmu.');
    }

    // ---------- LOGIN ----------
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->merge(['email' => strtolower(trim((string) $request->input('email')))]);

        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::attempt($kredensial)) {
            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi salah, silakan coba lagi.'])
            ->onlyInput('email');
    }

    // ---------- KELUAR ----------
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
