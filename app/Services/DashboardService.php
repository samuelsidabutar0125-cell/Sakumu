<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Support\Bulan;
use Carbon\Carbon;

class DashboardService
{
    /** Di bawah angka ini ikon dompet menjadi sedih (sama dengan frontend). */
    private const BATAS_SALDO = 100000;

    public function __construct(private SaldoService $saldoService) {}

    public function ringkasan(int $userId): array
    {
        $bulanIni = $this->saldoService->ringkasanBulan($userId, now());

        $riwayatHariIni = Transaksi::with('kategori')
            ->where('user_id', $userId)
            ->whereDate('tanggal', now()->toDateString())
            ->orderByDesc('id')
            ->get();

        return [
            'totalPemasukan' => $bulanIni['pemasukan'],
            'totalPengeluaran' => $bulanIni['pengeluaran'],
            'saldo' => $bulanIni['saldo'],
            'dompetSedih' => $bulanIni['saldo'] < self::BATAS_SALDO,
            'riwayatHariIni' => $riwayatHariIni,
            'periode' => Bulan::label(now()->format('Y-m')),
            // notifikasi gagal: saldo habis sebelum ganti bulan
            'notifGagal' => $bulanIni['saldo'] <= 0,
            // notifikasi sukses: bulan sebelumnya masih menyisakan uang
            'periodeSukses' => $this->periodeSukses($userId),
        ];
    }

    private function periodeSukses(int $userId): ?string
    {
        $terakhir = Transaksi::where('user_id', $userId)
            ->where('jenis', 'pemasukan')
            ->whereDate('tanggal', '<', now()->startOfMonth()->toDateString())
            ->max('tanggal');

        if (! $terakhir) {
            return null;
        }

        $bulan = Carbon::parse($terakhir);

        return $this->saldoService->ringkasanBulan($userId, $bulan)['saldo'] > 0
            ? Bulan::label($bulan->format('Y-m'))
            : null;
    }
}
