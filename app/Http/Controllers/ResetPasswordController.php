<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LupaPasswordRequest;
use App\Http\Requests\Auth\PasswordBaruRequest;
use App\Http\Requests\Auth\VerifikasiOtpRequest;
use App\Services\ResetPasswordService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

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
        $otp = $this->resetService->kirimOtp($email);

        // Kirim kode OTP langsung ke email asli pengguna via Gmail SMTP
        Mail::raw(
            "Halo!\n\nKode OTP reset password Dompet Sakumu kamu adalah: {$otp}\n\nKode ini bersifat rahasia. Jangan bagikan kepada siapa pun.",
            function ($message) use ($email) {
                $message->to($email)
                    ->subject('Kode OTP Reset Password - Dompet Sakumu');
            }
        );

        // PENTING: minta kode baru = verifikasi lama batal (cegah pengambilalihan akun)
        $request->session()->forget('email_terverifikasi');
        $request->session()->put([
            'reset_email' => $email,
            'otp_berlaku_sampai' => now()->timestamp + ResetPasswordService::MASA_BERLAKU,
        ]);

        return redirect()->route('password.verify.form')
            ->with('sukses', 'Kode verifikasi telah dikirim ke email Anda.');
    }

    public function showVerifikasi(Request $request)
    {
        if (! $request->session()->has('reset_email')) {
            return redirect()->route('password.request');
        }

        return view('auth.verifikasi', [
            'email' => $request->session()->get('reset_email'),
            'sisaDetik' => max(0, (int) $request->session()->get('otp_berlaku_sampai') - now()->timestamp),
        ]);
    }

    public function verifikasiOtp(VerifikasiOtpRequest $request)
    {
        $email = (string) $request->session()->get('reset_email');
        $this->resetService->cekOtp($email, $request->validated('otp'));

        $request->session()->regenerate();
        $request->session()->put('email_terverifikasi', $email);

        return redirect()->route('password.reset.form');
    }

    public function showPasswordBaru(Request $request)
    {
        if (! $request->session()->has('email_terverifikasi')) {
            return redirect()->route('password.request');
        }

        return view('auth.password-baru');
    }

    public function simpanPasswordBaru(PasswordBaruRequest $request)
    {
        $email = $request->session()->get('email_terverifikasi');

        if (! $email) {
            return redirect()->route('password.request');
        }

        $this->resetService->simpanPasswordBaru($email, $request->validated('password'));

        $request->session()->forget(['reset_email', 'email_terverifikasi', 'otp_berlaku_sampai']);

        return redirect()->route('login')
            ->with('sukses', 'Password berhasil diperbarui! Silakan login dengan password baru.');
    }
}