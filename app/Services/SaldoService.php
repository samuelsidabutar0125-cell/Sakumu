<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Support\Bulan;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

/** Uang saku bulanan = transaksi jenis 'pemasukan'. Hanya 1x per bulan. */
class SaldoService
{
    public function opsiForm(): array
    {
        return [
            'opsiBulan' => Bulan::opsiTahun((int) now()->format('Y')),
            'bulanIni' => now()->format('Y-m'),
        ];
    }

    /** Cek apakah user sudah mengisi uang saku di bulan berjalan. */
    public function sudahIsiBulanIni(int $userId): bool
    {
        return Transaksi::where('user_id', $userId)
            ->where('jenis', 'pemasukan')
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->exists();
    }

    /** Melempar ValidationException kalau bulan itu sudah diisi. */
    public function simpan(int $userId, string $bulan, int|string $nominal): Transaksi
    {
        $awalBulan = Carbon::createFromFormat('Y-m-d', $bulan.'-01')->startOfDay();

        $sudahAda = Transaksi::where('user_id', $userId)
            ->where('jenis', 'pemasukan')
            ->whereYear('tanggal', $awalBulan->year)
            ->whereMonth('tanggal', $awalBulan->month)
            ->exists();

        if ($sudahAda) {
            throw ValidationException::withMessages([
                'bulan' => 'Uang saku '.Bulan::label($bulan).' sudah pernah diisi! Hanya bisa 1 kali dalam sebulan.',
            ]);
        }

        return Transaksi::create([
            'user_id' => $userId,
            'kategori_id' => null,
            'jenis' => 'pemasukan',
            'nominal' => $nominal,
            'tanggal' => $awalBulan->toDateString(),
            'keterangan' => 'Uang Saku Bulanan',
        ]);
    }
}
