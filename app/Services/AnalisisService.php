<?php

namespace App\Services;

use App\Models\Transaksi;

class AnalisisService
{
    public function rincian(int $userId, string $dari, string $sampai): array
    {
        $rincian = Transaksi::with('kategori')
            ->where('user_id', $userId)
            ->where('jenis', 'pengeluaran')
            ->whereBetween('tanggal', [$dari, $sampai])
            ->get()
            ->groupBy('kategori_id')
            ->map(fn ($grup) => [
                'kategori' => $grup->first()->kategori->nama_kategori ?? 'Lainnya',
                'total' => (float) $grup->sum('nominal'),
            ])
            ->sortByDesc('total')
            ->values();

        return [
            'dari' => $dari,
            'sampai' => $sampai,
            'rincian' => $rincian,
            'totalPengeluaran' => (float) $rincian->sum('total'),
        ];
    }
}
