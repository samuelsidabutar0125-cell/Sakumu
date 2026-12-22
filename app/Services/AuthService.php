<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthService
{
    private const MAKS_GAGAL = 5;

    /** Buat akun baru. Password di-hash otomatis oleh cast 'hashed' di model User. */
    public function register(array $data): User
    {
        return User::create($data);
    }

    /** Coba login. Dikunci 1 menit setelah 5 kali gagal (per email + IP). */
    public function login(array $kredensial, string $ip): bool
    {
        $kunci = 'login|'.$kredensial['email'].'|'.$ip;

        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_GAGAL)) {
            throw ValidationException::withMessages([
                'email' => 'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($kunci).' detik.',
            ]);
        }

        if (! Auth::attempt($kredensial)) {
            RateLimiter::hit($kunci, 60);

            return false;
        }

        RateLimiter::clear($kunci);

        return true;
    }
}
