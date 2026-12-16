<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - Dompet Sakumu</title>
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
</head>
<body>
    <div class="container">
        <h1>Riwayat Transaksi</h1>

        <div class="baris-kontrol">
            <a href="{{ route('dashboard') }}" class="tombol-beranda" title="Kembali ke Beranda">
                <img src="{{ asset('assets/panah kanan.png') }}" alt="Kembali ke Beranda" class="ikon-beranda">
                <span class="teks-kembali">Kembali</span>
            </a>

            <form method="GET" action="{{ route('riwayat.index') }}" class="kotak-bulan" id="kotakPilihBulan">
                <label for="pilihBulan">Bulan :</label>
                <select id="pilihBulan" name="bulan" onchange="this.form.submit()">
                    @foreach ($daftarBulan as $kode => $nama)
                        <option value="{{ $kode }}" {{ $bulan === $kode ? 'selected' : '' }}>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
                <img src="{{ asset('assets/panah3.png') }}" alt="Pilih Bulan" class="ikon-bulan" id="ikonPanahBulan">
            </form>
        </div>

        <div id="daftarRiwayat" class="daftar-riwayat">
            <h2 class="judul-bulan">{{ $labelBulan }}</h2>
            <p style="font-size: 13px; color: #666; margin-top: -8px; margin-bottom: 16px;">
                Mencatat sejak {{ $mulaiMencatat }}
            </p>

            @forelse ($transaksi as $item)
                <div class="item-riwayat" style="display: flex; justify-content: space-between; align-items: center; padding: 12px 16px; border-bottom: 1px solid #eee;">
                    <div>
                        <strong style="display: block;">{{ $item->keterangan }}</strong>
                        <small style="color: #666;">
                            {{ $item->kategori->nama_kategori ?? 'Lainnya' }} &bull; {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('d F Y') }}
                        </small>
                    </div>
                    <span style="font-weight: 700; color: #e74c3c;">
                        - Rp {{ number_format($item->nominal, 0, ',', '.') }}
                    </span>
                </div>
            @empty
                <div class="kotak-kosong">
                    Belum ada riwayat transaksi
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>