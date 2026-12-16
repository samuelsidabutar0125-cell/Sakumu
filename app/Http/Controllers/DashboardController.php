<?php

namespace App\Services;

use App\Models\Transaksi;

class DashboardService
{
    /** Di bawah batas ini gambar dompet berubah sedih. */
    private const BATAS_SALDO = 50000;

    public function ringkasan(int $userId): array
    {
        $total = Transaksi::where('user_id', $userId)
            ->selectRaw('jenis, SUM(nominal) as total')
            ->groupBy('jenis')
            ->pluck('total', 'jenis');

        $pemasukan = (float) ($total['pemasukan'] ?? 0);
        $pengeluaran = (float) ($total['pengeluaran'] ?? 0);
        $saldo = $pemasukan - $pengeluaran;

        $riwayatTerbaru = Transaksi::with('kategori')
            ->where('user_id', $userId)
            ->where('jenis', 'pengeluaran')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return [
            'totalPemasukan' => $pemasukan,
            'totalPengeluaran' => $pengeluaran,
            'saldo' => $saldo,
            'saldoRendah' => $saldo < self::BATAS_SALDO,
            'notifSukses' => $saldo > 0,
            'riwayatTerbaru' => $riwayatTerbaru,
        ];
    }
}