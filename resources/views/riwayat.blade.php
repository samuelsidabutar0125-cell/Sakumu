@extends('layouts.app')
@section('hide_sidebar', true)

@section('title', 'Riwayat Transaksi Sakumu')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/riwayat.css') }}">
@endpush

@section('content')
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
                        <option value="{{ $kode }}" @selected($bulan === $kode)>
                            {{ $nama }}
                        </option>
                    @endforeach
                </select>
                <img src="{{ asset('assets/panah3.png') }}" alt="Pilih Bulan" class="ikon-bulan" id="ikonPanahBulan">
            </form>
        </div>

        <div id="daftarRiwayat" class="daftar-riwayat">
            <h2 class="judul-bulan">{{ $labelBulan }}</h2>

            @forelse ($transaksi as $item)
                @php
                    $masuk = $item->jenis === 'pemasukan';
                    $kategori = $masuk ? 'Pemasukan' : ($item->kategori?->label() ?? 'Lainnya');
                @endphp
                <div class="baris">
                    <div class="waktu" style="display: flex; align-items: center; gap: 8px;">
                        @unless ($masuk)
                            <img src="{{ asset('assets/'.($item->kategori?->ikon() ?? 'lainnya.png')) }}" alt="" style="width: 22px; height: 22px; object-fit: contain;">
                        @endunless
                        <span>{{ $item->waktu() }}</span>
                    </div>
                    <div class="keterangan" style="display: flex; align-items: center; justify-content: flex-start; gap: 10px; flex-wrap: wrap;">
                        <span>{{ $item->keterangan }}</span>
                        <span style="font-weight: 500; font-size: 0.85em; padding: 3px 10px; border-radius: 999px; {{ $masuk ? 'background: #dcfce7; color: #166534;' : 'background: #f1f5f9; color: #475569;' }}">{{ $kategori }}</span>
                    </div>
                    <div class="nominal {{ $masuk ? 'pemasukan' : '' }}">{{ $masuk ? '+' : '-' }}RP {{ number_format($item->nominal, 0, ',', '.') }}</div>
                </div>
            @empty
                <div class="kotak-kosong">
                    Belum ada riwayat transaksi
                </div>
            @endforelse
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.getElementById('ikonPanahBulan').addEventListener('click', function () {
            const pilih = document.getElementById('pilihBulan');
            pilih.showPicker ? pilih.showPicker() : pilih.focus();
        });
    </script>
@endpush
