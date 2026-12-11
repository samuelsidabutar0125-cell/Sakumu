<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Support\Bulan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Riwayat transaksi per bulan. Contoh alamat: /riwayat?bulan=2026-12 */
class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (string) $request->query('bulan', now()->format('Y-m'));

        // Kalau format salah, pakai bulan ini
        if (! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $bulan)) {
            $bulan = now()->format('Y-m');
        }

        $awal = Carbon::createFromFormat('Y-m-d', $bulan . '-01')->startOfDay();

        $transaksi = Transaksi::with('kategori')
            ->where('user_id', Auth::id())
            ->whereYear('tanggal', $awal->year)
            ->whereMonth('tanggal', $awal->month)
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->get();

        // Isi dropdown bulan: semua bulan yang punya transaksi + bulan yang sedang dibuka
        $daftarBulan = Transaksi::where('user_id', Auth::id())
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as bulan")
            ->distinct()
            ->pluck('bulan')
            ->push($bulan)
            ->unique()
            ->sortDesc()
            ->values();

        return view('riwayat', [
            'bulan' => $bulan,
            'labelBulan' => Bulan::label($bulan),
            'daftarBulan' => $daftarBulan,
            'transaksi' => $transaksi,
        ]);
    }
}
