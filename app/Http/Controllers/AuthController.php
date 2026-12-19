<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthService;
use App\Services\SaldoService;
use App\Support\AkunPerangkat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function __construct(
        private AuthService $authService,
        private SaldoService $saldoService
    ) {}

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(RegisterRequest $request)
    {
        $user = $this->authService->register($request->validated());

        Auth::login($user);
        $request->session()->regenerate();
        AkunPerangkat::ingat($user->id);

        return redirect()->route('saldo.create')
            ->with('sukses', 'Akun berhasil dibuat! Silakan masukkan saldo awalmu.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request)
    {
        if (! $this->authService->login($request->validated(), (string) $request->ip())) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah, silakan coba lagi.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();
        AkunPerangkat::ingat(Auth::id());

        $sapaan = 'Login berhasil! Selamat datang, '.Auth::user()->name;

        if (! $this->saldoService->sudahIsiBulanIni(Auth::id())) {
            return redirect()->route('saldo.create')->with('sukses', $sapaan);
        }

        return redirect()->intended(route('dashboard'))->with('sukses', $sapaan);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
