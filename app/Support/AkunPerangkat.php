<?php

namespace App\Support;

class AkunPerangkat
{
    public static function ingat(?int $userId): void
    {
        if (!$userId) {
            return;
        }

        $daftar = session('akun_perangkat', []);

        if (!in_array($userId, $daftar, true)) {
            $daftar[] = $userId;
            session(['akun_perangkat' => $daftar]);
        }
    }

    public static function daftar(): array
    {
        return session('akun_perangkat', []);
    }
}