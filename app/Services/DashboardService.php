<?php

namespace App\Services;

use App\Models\Transaksi;

class DashboardService
{
    /** Batas dompet senang adalah di atas Rp 100.000 sesuai frontend baru. */
    private const BATAS_SALDO = 100000;

    public function ringkasan(int $userId): array
    {
        $total = Transaksi::where('user_id', $userId)
            ->selectRaw('jenis, SUM(nominal) as total')
            ->groupBy('jenis')
            ->pluck('total', 'jenis');

        $pemasukan = (float) ($total['pemasukan'] ?? 0);
        $pengeluaran = (float) ($total['pengeluaran'] ?? 0);
        $saldo = $pemasukan - $pengeluaran;

        // Riwayat transaksi satu hari penuh (hari ini) untuk di-scroll di beranda
        $riwayatHariIni = Transaksi::with('kategori')
            ->where('user_id', $userId)
            ->where('jenis', 'pengeluaran')
            ->whereDate('tanggal', now()->toDateString())
            ->orderByDesc('id')
            ->get();

        return [
            'totalPemasukan'   => $pemasukan,
            'totalPengeluaran' => $pengeluaran,
            'saldo'            => $saldo,
            'saldoRendah'      => $saldo > 0 && $saldo <= self::BATAS_SALDO,
            'saldoHabis'       => $saldo <= 0,
            'notifSukses'      => $saldo > self::BATAS_SALDO,
            'riwayatHariIni'   => $riwayatHariIni,
            'riwayatTerbaru'   => $riwayatHariIni, // Tetap dikirim agar kompatibel jika Blade masih memanggil nama lama
        ];
    }
}