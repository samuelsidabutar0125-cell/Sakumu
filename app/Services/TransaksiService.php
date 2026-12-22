<?php

namespace App\Services;

use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TransaksiService
{
    public function __construct(private SaldoService $saldoService) {}

    public function daftarKategori(): Collection
    {
        return Kategori::orderBy('id')->get();
    }

    /** Pengeluaran ditolak kalau saldo bulan ini habis atau tidak cukup. */
    public function simpanPengeluaran(int $userId, array $data): Transaksi
    {
        $kategori = Kategori::findOrFail($data['kategori_id']);

        return DB::transaction(function () use ($userId, $data, $kategori) {
            User::whereKey($userId)->lockForUpdate()->first();

            $saldo = $this->saldoService->ringkasanBulan($userId, now())['saldo'];

            if ($saldo <= 0 || $data['nominal'] > $saldo) {
                throw ValidationException::withMessages([
                    'saldo' => $saldo <= 0
                        ? 'Kamu sadar gak sih, Saldo kamu saat ini Rp0?'
                        : 'Maaf saldo anda tidak cukup!',
                ]);
            }

            return Transaksi::create([
                'user_id' => $userId,
                'kategori_id' => $kategori->id,
                'jenis' => 'pengeluaran',
                'nominal' => $data['nominal'],
                'tanggal' => now()->toDateString(),
                // keterangan kosong -> pakai nama kategori
                'keterangan' => ($data['keterangan'] ?? null) ?: $kategori->label(),
            ]);
        });
    }
}
