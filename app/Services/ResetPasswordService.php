<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ResetPasswordService
{
    /** Buat OTP 6 digit dan simpan di cache selama 10 menit. */
    public function kirimOtp(string $email): void
    {
        $otp = (string) random_int(100000, 999999);

        Cache::put('otp_reset_'.$email, $otp, now()->addMinutes(10));

        // Tercatat di storage/logs/laravel.log agar mudah dites secara lokal
        Log::info("Kode OTP Reset Password untuk {$email}: {$otp}");
    }

    /** Cek kecocokan OTP. Lempar ValidationException jika salah atau kedaluwarsa. */
    public function cekOtp(string $email, string $otp): void
    {
        $kodeTersimpan = Cache::get('otp_reset_'.$email);

        if (! $kodeTersimpan || $kodeTersimpan !== $otp) {
            throw ValidationException::withMessages([
                'otp' => 'Kode verifikasi salah atau sudah kedaluwarsa.',
            ]);
        }

        Cache::forget('otp_reset_'.$email);
    }

    /** Simpan password baru ke tabel users. */
    public function simpanPasswordBaru(string $email, string $passwordBaru): void
    {
        User::where('email', $email)->update([
            'password' => Hash::make($passwordBaru),
        ]);
    }
}
