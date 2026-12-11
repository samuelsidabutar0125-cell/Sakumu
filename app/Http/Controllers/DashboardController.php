<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /** Batas saldo: di bawah ini gambar dompet berubah sedih (sama seperti dashsbord.js). */
    private const BATAS_SALDO = 50000;

    public function index()
    {
        $userId = Auth::id();

        $totalPemasukan = (float) Transaksi::where('user_id', $userId)
            ->where('jenis', 'pemasukan')
            ->sum('nominal');

        $totalPengeluaran = (float) Transaksi::where('user_id', $userId)
            ->where('jenis', 'pengeluaran')
            ->sum('nominal');

        $saldo = $totalPemasukan - $totalPengeluaran;

        // Tiga pengeluaran terbaru untuk tabel di dashboard
        $riwayatTerbaru = Transaksi::with('kategori')
            ->where('user_id', $userId)
            ->where('jenis', 'pengeluaran')
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        return view('dashboard', [
            'user' => Auth::user(),
            'totalPemasukan' => $totalPemasukan,
            'totalPengeluaran' => $totalPengeluaran,
            'saldo' => $saldo,
            'saldoRendah' => $saldo < self::BATAS_SALDO,   // dompet sedih / senang
            'notifSukses' => $saldo > 0,                   // notifikasi penghargaan / peringatan
            'riwayatTerbaru' => $riwayatTerbaru,
        ]);
    }
}
