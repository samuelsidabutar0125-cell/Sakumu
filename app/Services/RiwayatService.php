<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Models\User;
use App\Support\Bulan;
use Carbon\Carbon;

class RiwayatService
{
    public function perBulan(User $user, string $bulan): array
    {
        // Pilihan bulan: dari bulan mulai mencatat sampai bulan berjalan
        $pertama = Transaksi::where('user_id', $user->id)->min('tanggal');
        $mulai = Carbon::parse($pertama ?? $user->created_at)->min($user->created_at)->startOfMonth();

        $daftarBulan = [];
        for ($b = $mulai->copy(); $b->lte(now()->startOfMonth()); $b->addMonth()) {
            $daftarBulan[$b->format('Y-m')] = Bulan::label($b->format('Y-m'));
        }

        if (! isset($daftarBulan[$bulan])) {
            $bulan = now()->format('Y-m');
        }

        $awal = Carbon::createFromFormat('Y-m-d', $bulan.'-01');

        $transaksi = Transaksi::with('kategori')
            ->where('user_id', $user->id)
            ->whereYear('tanggal', $awal->year)
            ->whereMonth('tanggal', $awal->month)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        return [
            'bulan' => $bulan,
            'labelBulan' => Bulan::label($bulan),
            'daftarBulan' => $daftarBulan,
            'transaksi' => $transaksi,
        ];
    }
}
