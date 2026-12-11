<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/** Mencatat pengeluaran (halaman "Tambah Transaksi Baru"). */
class TransaksiController extends Controller
{
    public function create()
    {
        return view('transaksi.create', [
            'daftarKategori' => Kategori::orderBy('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge(['nominal' => preg_replace('/\D/', '', (string) $request->input('nominal'))]);

        $data = $request->validate([
            'kategori_id' => ['required', 'exists:kategori,id'],
            'keterangan' => ['nullable', 'string', 'max:255'],
            'nominal' => ['required', 'integer', 'min:1', 'max:999999999999'],
        ], [
            'kategori_id.required' => 'Pilih kategori terlebih dahulu!',
            'kategori_id.exists' => 'Kategori tidak ditemukan.',
            'nominal.required' => 'Isi nominal saldo!',
            'nominal.integer' => 'Nominal harus berupa angka.',
            'nominal.min' => 'Nominal harus lebih dari 0.',
        ]);

        $kategori = Kategori::findOrFail($data['kategori_id']);

        Transaksi::create([
            'user_id' => Auth::id(),
            'kategori_id' => $kategori->id,
            'jenis' => 'pengeluaran',
            'nominal' => $data['nominal'],
            'tanggal' => now()->toDateString(),
            // Kalau keterangan dikosongkan, pakai nama kategori (sama seperti kategori.js)
            'keterangan' => $data['keterangan'] ?: $kategori->nama_kategori,
        ]);

        return redirect()->route('dashboard')->with('sukses', 'Transaksi berhasil disimpan!');
    }
}
