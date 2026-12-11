<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Support\Bulan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Halaman "Isi Saldo" = mengisi uang saku bulanan.
 * Disimpan sebagai transaksi jenis "pemasukan". Hanya boleh satu kali per bulan.
 */
class SaldoController extends Controller
{
    public function create()
    {
        return view('saldo.create', [
            'opsiBulan' => Bulan::opsiTahun((int) now()->format('Y')),
            'bulanIni' => now()->format('Y-m'),
        ]);
    }

    public function store(Request $request)
    {
        // Ambil angkanya saja: "1.500.000" -> "1500000"
        $request->merge(['nominal' => preg_replace('/\D/', '', (string) $request->input('nominal'))]);

        $data = $request->validate([
            'bulan' => ['required', 'date_format:Y-m'],
            'nominal' => ['required', 'integer', 'min:1', 'max:999999999999'],
        ], [
            'bulan.required' => 'Pilih bulan terlebih dahulu.',
            'bulan.date_format' => 'Format bulan tidak valid.',
            'nominal.required' => 'Masukkan uang.',
            'nominal.integer' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal harus lebih dari 0.',
        ]);

        $awalBulan = Carbon::createFromFormat('Y-m-d', $data['bulan'] . '-01')->startOfDay();

        $sudahAda = Transaksi::where('user_id', Auth::id())
            ->where('jenis', 'pemasukan')
            ->whereYear('tanggal', $awalBulan->year)
            ->whereMonth('tanggal', $awalBulan->month)
            ->exists();

        if ($sudahAda) {
            return back()
                ->withErrors(['bulan' => 'Uang saku ' . Bulan::label($data['bulan']) . ' sudah pernah diisi! Hanya bisa 1 kali dalam sebulan.'])
                ->withInput();
        }

        Transaksi::create([
            'user_id' => Auth::id(),
            'kategori_id' => null,
            'jenis' => 'pemasukan',
            'nominal' => $data['nominal'],
            'tanggal' => $awalBulan->toDateString(),
            'keterangan' => 'Uang Saku Bulanan',
        ]);

        return redirect()->route('dashboard')
            ->with('sukses', 'Saldo awal bulan ' . Bulan::label($data['bulan']) . ' berhasil disimpan!');
    }
}
