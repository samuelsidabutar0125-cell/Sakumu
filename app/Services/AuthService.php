<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthService
{
    /** Buat akun baru. Password di-hash otomatis oleh cast 'hashed' di model User. */
    public function register(array $data): User
    {
        return User::create($data);
    }

    /** Coba login. true kalau email & password cocok. */
    public function login(array $kredensial): bool
    {
        return Auth::attempt($kredensial);
    }
}
