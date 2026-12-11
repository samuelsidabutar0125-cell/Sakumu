<?php

namespace Database\Seeders;

use App\Models\Kategori;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(KategoriSeeder::class);

        // Akun contoh (password diketahui umum) HANYA untuk komputer lokal
        if (! app()->isLocal()) {
            return;
        }

        // Akun contoh untuk demo ke dosen: demo@sakumu.test / Demo@1234
        $demo = User::firstOrCreate(
            ['email' => 'demo@sakumu.test'],
            ['name' => 'Demo Sakumu', 'password' => 'Demo@1234']
        );

        if (Transaksi::where('user_id', $demo->id)->exists()) {
            return;
        }

        $awalBulan = now()->startOfMonth();

        Transaksi::create([
            'user_id' => $demo->id,
            'kategori_id' => null,
            'jenis' => 'pemasukan',
            'nominal' => 1500000,
            'tanggal' => $awalBulan->toDateString(),
            'keterangan' => 'Uang Saku Bulanan',
        ]);

        $idKategori = Kategori::pluck('id', 'nama_kategori');

        $contoh = [
            ['Makanan/Minuman', 25000, 'Makan siang', 0],
            ['Transportasi', 15000, 'Ongkos ke kampus', 1],
            ['Pendidikan/Tugas', 50000, 'Print tugas', 2],
            ['Makanan/Minuman', 18000, 'Kopi', 3],
            ['Tempat Tinggal', 500000, 'Bayar kos', 4],
        ];

        foreach ($contoh as [$namaKategori, $nominal, $keterangan, $hari]) {
            Transaksi::create([
                'user_id' => $demo->id,
                'kategori_id' => $idKategori[$namaKategori],
                'jenis' => 'pengeluaran',
                'nominal' => $nominal,
                'tanggal' => $awalBulan->copy()->addDays($hari)->min(now())->toDateString(),
                'keterangan' => $keterangan,
            ]);
        }
    }
}
