<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Support\Bulan;
use Carbon\Carbon;

class RiwayatService
{
    public function perBulan(int $userId, string $bulan): array
    {
        $awal = Carbon::createFromFormat('Y-m-d', $bulan.'-01')->startOfDay();

        $transaksi = Transaksi::with('kategori')
            ->where('user_id', $userId)
            ->whereYear('tanggal', $awal->year)
            ->whereMonth('tanggal', $awal->month)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        // Dropdown: semua bulan yang punya transaksi + bulan yang sedang dibuka.
        // Pakai PHP (bukan DATE_FORMAT) supaya jalan di MySQL maupun SQLite.
        $daftarBulan = Transaksi::where('user_id', $userId)
            ->pluck('tanggal')
            ->map(fn ($tgl) => Carbon::parse($tgl)->format('Y-m'))
            ->push($bulan)
            ->unique()
            ->sortDesc()
            ->values();

        // Ambil bulan dan tahun paling awal user mulai mencatat
        $pertama = Transaksi::where('user_id', $userId)->min('tanggal');
        $mulaiMencatat = $pertama
            ? Bulan::label(Carbon::parse($pertama)->format('Y-m'))
            : Bulan::label($bulan);

        return [
            'bulan' => $bulan,
            'labelBulan' => Bulan::label($bulan),
            'mulaiMencatat' => $mulaiMencatat,
            'daftarBulan' => $daftarBulan,
            'transaksi' => $transaksi,
        ];
    }
}
