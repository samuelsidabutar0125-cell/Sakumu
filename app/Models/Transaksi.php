<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transaksi extends Model
{
    protected $table = 'transaksi';

    protected $fillable = [
        'user_id',
        'kategori_id',
        'jenis',
        'nominal',
        'tanggal',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'decimal:2',
        ];
    }

    /** Contoh: "22/12/2026 • 09:51" (jam hanya jika dicatat pada hari yang sama). */
    public function waktu(): string
    {
        $jam = $this->created_at?->isSameDay($this->tanggal) ? ' • '.$this->created_at->format('H:i') : '';

        return $this->tanggal->format('d/m/Y').$jam;
    }

    /** Transaksi ini milik satu pengguna. */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Transaksi ini punya satu kategori (kosong untuk uang saku / pemasukan). */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }
}
