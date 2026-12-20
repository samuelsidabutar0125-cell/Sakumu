<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Models\User;
use App\Support\Bulan;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/** Uang saku bulanan = transaksi jenis 'pemasukan'. Hanya 1x per bulan. */
class SaldoService
{
    public function opsiForm(): array
    {
        $bulanIni = now()->format('Y-m');

        return [
            'opsiBulan' => [$bulanIni => 'Bulan : '.Bulan::label($bulanIni)],
            'bulanIni' => $bulanIni,
        ];
    }

    /** Cek apakah user sudah mengisi uang saku di bulan berjalan. */
    public function sudahIsiBulanIni(int $userId): bool
    {
        return $this->transaksiBulan($userId, now())->where('jenis', 'pemasukan')->exists();
    }

    /** Total pemasukan, pengeluaran, dan saldo pada satu bulan. */
    public function ringkasanBulan(int $userId, Carbon $bulan): array
    {
        $total = $this->transaksiBulan($userId, $bulan)
            ->selectRaw('jenis, SUM(nominal) as total')
            ->groupBy('jenis')
            ->pluck('total', 'jenis');

        $pemasukan = (float) ($total['pemasukan'] ?? 0);
        $pengeluaran = (float) ($total['pengeluaran'] ?? 0);

        return [
            'pemasukan' => $pemasukan,
            'pengeluaran' => $pengeluaran,
            'saldo' => $pemasukan - $pengeluaran,
        ];
    }

    /** Melempar ValidationException kalau bulan itu sudah diisi. */
    public function simpan(int $userId, string $bulan, int|string $nominal): Transaksi
    {
        $awalBulan = Carbon::createFromFormat('Y-m-d', $bulan.'-01')->startOfDay();

        return DB::transaction(function () use ($userId, $bulan, $nominal, $awalBulan) {
            // kunci baris user supaya klik ganda tidak menghasilkan dua pemasukan
            User::whereKey($userId)->lockForUpdate()->first();

            if ($this->transaksiBulan($userId, $awalBulan)->where('jenis', 'pemasukan')->exists()) {
                throw ValidationException::withMessages([
                    'bulan' => 'Uang saku '.Bulan::label($bulan).' sudah pernah diisi! Hanya bisa 1 kali dalam sebulan.',
                ]);
            }

            return Transaksi::create([
                'user_id' => $userId,
                'kategori_id' => null,
                'jenis' => 'pemasukan',
                'nominal' => $nominal,
                'tanggal' => now()->toDateString(), // tanggal dicatat (bulan berjalan)
                'keterangan' => 'Uang Saku Bulanan',
            ]);
        });
    }

    private function transaksiBulan(int $userId, Carbon $bulan)
    {
        return Transaksi::where('user_id', $userId)
            ->whereYear('tanggal', $bulan->year)
            ->whereMonth('tanggal', $bulan->month);
    }
}
