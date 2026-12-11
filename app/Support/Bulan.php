<?php

namespace App\Support;

/**
 * Pembantu kecil untuk nama bulan dalam bahasa Indonesia.
 * Format bulan di seluruh aplikasi: "YYYY-MM" (contoh: 2026-12).
 */
class Bulan
{
    public const NAMA = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
    ];

    /** "2026-12" -> "Desember 2026" */
    public static function label(string $tahunBulan): string
    {
        [$tahun, $bulan] = explode('-', $tahunBulan);

        return self::NAMA[(int) $bulan] . ' ' . $tahun;
    }

    /** Dua belas bulan pada satu tahun: ['2026-01' => 'Januari 2026', ...] */
    public static function opsiTahun(int $tahun): array
    {
        $hasil = [];
        foreach (self::NAMA as $nomor => $nama) {
            $hasil[sprintf('%04d-%02d', $tahun, $nomor)] = $nama . ' ' . $tahun;
        }

        return $hasil;
    }
}
