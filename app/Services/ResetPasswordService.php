<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ResetPasswordService
{
    public const MASA_BERLAKU = 300; // detik (5 menit, sesuai tulisan di frontend)

    private const MAKS_SALAH = 5;

    /** Buat OTP 6 digit, simpan dalam bentuk hash, lalu kirim lewat email. */
    public function kirimOtp(string $email): string
    {
        $batas = 'otp-kirim|'.$email;

        if (RateLimiter::tooManyAttempts($batas, 3)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu sering meminta kode. Coba lagi dalam '.RateLimiter::availableIn($batas).' detik.',
            ]);
        }
        RateLimiter::hit($batas, 600);

        $otp = (string) random_int(100000, 999999);

        Cache::put($this->kunci($email), Hash::make($otp), self::MASA_BERLAKU);
        RateLimiter::clear('otp-salah|'.$email);

        // Dengan MAIL_MAILER=log, isi email tercatat di storage/logs/laravel.log
        Mail::raw("Kode verifikasi Dompet Sakumu Anda: {$otp} (berlaku 5 menit).", function ($pesan) use ($email) {
            $pesan->to($email)->subject('Kode Verifikasi Dompet Sakumu');
        });

        return $otp;
    }

    /** Cek OTP. Setelah 5 kali salah, kode hangus. */
    public function cekOtp(string $email, string $otp): void
    {
        $hash = Cache::get($this->kunci($email));

        if (! $hash || ! Hash::check($otp, $hash)) {
            RateLimiter::hit('otp-salah|'.$email, self::MASA_BERLAKU);

            if (RateLimiter::tooManyAttempts('otp-salah|'.$email, self::MAKS_SALAH)) {
                Cache::forget($this->kunci($email));
            }

            throw ValidationException::withMessages([
                'otp' => 'Kode verifikasi salah atau sudah kedaluwarsa.',
            ]);
        }

        Cache::forget($this->kunci($email));
    }

    /** Simpan password baru dan putus semua sesi lama akun tersebut. */
    public function simpanPasswordBaru(string $email, string $passwordBaru): void
    {
        $user = User::where('email', $email)->firstOrFail();

        $user->forceFill([
            'password' => $passwordBaru, // di-hash oleh cast 'hashed'
            'remember_token' => Str::random(60),
        ])->save();

        if (config('session.driver') === 'database') {
            DB::table(config('session.table'))->where('user_id', $user->id)->delete();
        }
    }

    private function kunci(string $email): string
    {
        return 'otp_reset_'.$email;
    }
}
