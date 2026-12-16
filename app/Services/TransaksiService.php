<?php

namespace App\Services;

use App\Models\Kategori;
use App\Models\Transaksi;
use Illuminate\Database\Eloquent\Collection;

class TransaksiService
{
    public function daftarKategori(): Collection
    {
        return Kategori::orderBy('id')->get();
    }

    public function simpanPengeluaran(int $userId, array $data): Transaksi
    {
        $kategori = Kategori::findOrFail($data['kategori_id']);

        return Transaksi::create([
            'user_id' => $userId,
            'kategori_id' => $kategori->id,
            'jenis' => 'pengeluaran',
            'nominal' => $data['nominal'],
            'tanggal' => now()->toDateString(),
            // keterangan kosong -> pakai nama kategori
            'keterangan' => ($data['keterangan'] ?? null) ?: $kategori->nama_kategori,
        ]);
    }
}
