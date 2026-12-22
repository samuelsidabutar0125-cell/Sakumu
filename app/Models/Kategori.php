<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = ['nama_kategori'];

    /** File ikon di public/assets per kategori. */
    private const IKON = [
        'Makanan/Minuman' => 'makanan.png',
        'Transportasi' => 'transportasi.png',
        'Pendidikan/Tugas' => 'pendidikan.png',
        'Tempat Tinggal' => 'tempat tinggal.png',
        'Kebutuhan Lainnya' => 'lainnya.png',
    ];

    public function ikon(): string
    {
        return self::IKON[$this->nama_kategori] ?? 'lainnya.png';
    }

    /** Teks yang ditampilkan (mengikuti tulisan di frontend asli). */
    public function label(): string
    {
        return $this->nama_kategori === 'Kebutuhan Lainnya' ? 'kebutuhan lain nya' : $this->nama_kategori;
    }

    /** Satu kategori dipakai oleh banyak transaksi. */
    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class, 'kategori_id');
    }
}
