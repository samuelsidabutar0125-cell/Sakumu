<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

/** Analisis pengeluaran per kategori. Contoh: /analisis?dari=2026-12-01&sampai=2026-12-31 */
class AnalisisController extends Controller
{
    public function index(Request $request)
    {
        $cek = Validator::make($request->query(), [
            'dari' => ['required', 'date_format:Y-m-d'],
            'sampai' => ['required', 'date_format:Y-m-d', 'after_or_equal:dari'],
        ]);

        // Kalau rentang tanggal kosong atau salah, pakai awal bulan sampai hari ini
        if ($cek->fails()) {
            $dari = now()->startOfMonth()->toDateString();
            $sampai = now()->toDateString();
        } else {
            $dari = $request->query('dari');
            $sampai = $request->query('sampai');
        }

        $rincian = Transaksi::with('kategori')
            ->where('user_id', Auth::id())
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

        return view('analisis', [
            'dari' => $dari,
            'sampai' => $sampai,
            'rincian' => $rincian,
            'totalPengeluaran' => (float) $rincian->sum('total'),
        ]);
    }
}
