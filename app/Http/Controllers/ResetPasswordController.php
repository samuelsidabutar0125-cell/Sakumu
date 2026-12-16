<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LupaPasswordRequest;
use App\Http\Requests\Auth\PasswordBaruRequest;
use App\Http\Requests\Auth\VerifikasiOtpRequest;
use App\Services\ResetPasswordService;
use Illuminate\Http\Request;

class ResetPasswordController extends Controller
{
    public function __construct(private ResetPasswordService $resetService) {}

    public function showLupaPassword()
    {
        return view('auth.lupa-password');
    }

    public function kirimOtp(LupaPasswordRequest $request)
    {
        $email = $request->validated('email');
        $this->resetService->kirimOtp($email);

        $request->session()->put('reset_email', $email);

        return redirect()->route('password.verify.form')
            ->with('sukses', 'Kode verifikasi telah dikirim.');
    }

    public function showVerifikasi(Request $request)
    {
        if (! $request->session()->has('reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.verifikasi');
    }

    public function verifikasiOtp(VerifikasiOtpRequest $request)
    {
        $email = (string) $request->session()->get('reset_email');
        $this->resetService->cekOtp($email, $request->validated('otp'));

        $request->session()->put('otp_terverifikasi', true);

        return redirect()->route('password.reset.form');
    }

    public function showPasswordBaru(Request $request)
    {
        if (! $request->session()->get('otp_terverifikasi')) {
            return redirect()->route('password.request');
        }

        return view('auth.password-baru');
    }

    public function simpanPasswordBaru(PasswordBaruRequest $request)
    {
        $email = (string) $request->session()->get('reset_email');
        $this->resetService->simpanPasswordBaru($email, $request->validated('password'));

        $request->session()->forget(['reset_email', 'otp_terverifikasi']);

        return redirect()->route('login')
            ->with('sukses', 'Kata sandi berhasil diperbarui! Silakan login.');
    }
}
