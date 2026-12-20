<?php

namespace App\Services;

use App\Models\Kategori;
use App\Models\Transaksi;

class AnalisisService
{
    public function rincian(int $userId, string $dari, string $sampai): array
    {
        $total = Transaksi::where('user_id', $userId)
            ->where('jenis', 'pengeluaran')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->selectRaw('kategori_id, SUM(nominal) as total')
            ->groupBy('kategori_id')
            ->pluck('total', 'kategori_id');

        // Semua kategori tetap tampil (termasuk Rp 0), seperti frontend asli
        $rincian = Kategori::orderBy('id')->get()->map(fn (Kategori $k) => [
            'kategori' => $k->label(),
            'ikon' => $k->ikon(),
            'total' => (float) ($total[$k->id] ?? 0),
        ]);

        return [
            'dari' => $dari,
            'sampai' => $sampai,
            'rincian' => $rincian,
            'totalPengeluaran' => (float) $total->sum(),
        ];
    }
}
