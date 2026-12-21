@extends('layouts.app')
@section('hide_sidebar', true)

@section('title', 'Analisis Keuangan - Dompet Sakumu')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/analisis.css') }}">
@endpush

@section('content')
    <div class="wadah">
        <h1 class="judul-halaman">Analisis Keuangan</h1>

        <div class="baris-rentang">
            <div class="area-rentang">
                <button type="button" id="tombolBukaPopup" class="tombol-rentang" onclick="bukaPopupTanggal()">
                    <img src="{{ asset('assets/kalender.png') }}" alt="Kalender" class="gambar-kalender-dalam">
                    <span id="labelRentang">
                        {{ \Carbon\Carbon::parse($dari)->locale('id')->translatedFormat('d M Y') }} - {{ \Carbon\Carbon::parse($sampai)->locale('id')->translatedFormat('d M Y') }}
                    </span>
                </button>
                <button type="button" id="tombolKalenderKecil" class="tombol-kalender" onclick="bukaPopupTanggal()" title="Pilih rentang tanggal" aria-label="Pilih rentang tanggal">
                    <img src="{{ asset('assets/kalender.png') }}" alt="Kalender" class="gambar-kalender">
                </button>
            </div>
        </div>

        <section class="kotak-total">
            <div class="judul-total">Total Pengeluaran Seluruh Kategori</div>
            <div class="nominal-total" id="totalPengeluaran">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
        </section>

        <section class="kotak-tabel">
            <h2 class="judul-tabel">Tabel Rincian Kategori</h2>
            <table class="tabel-kategori">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th class="kolom-kanan">Nominal Pengeluaran</th>
                    </tr>
                </thead>
                <tbody id="isiTabelKategori">
                    @forelse ($rincian as $row)
                        <tr>
                            <td><img src="{{ asset('assets/'.$row['ikon']) }}" alt="{{ $row['kategori'] }}" style="width: 22px; height: 22px; object-fit: contain; vertical-align: middle; margin-right: 8px;">{{ $row['kategori'] }}</td>
                            <td class="kolom-kanan">Rp {{ number_format($row['total'], 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="2" class="baris-kosong">Belum ada pengeluaran pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <div class="aksi-bawah">
            <a href="{{ route('dashboard') }}" class="tombol-kembali">Kembali</a>
        </div>
    </div>

    <div class="lapisan-popup" id="overlayPopup">
        <div class="kotak-popup" role="dialog" aria-modal="true" aria-labelledby="judulPopupRentang">
            <div class="kepala-popup">
                <span id="judulPopupRentang">Pilih Rentang Tanggal</span>
            </div>

            <form method="GET" action="{{ route('analisis.index') }}" class="formulir-rentang" onsubmit="return cekRentang()">
                <div class="baris-tanggal">
                    <div class="kolom-tanggal">
                        <label for="tanggalDari">Dari</label>
                        <input type="date" id="tanggalDari" name="dari" value="{{ $dari }}" required>
                    </div>

                    <div class="kolom-tanggal">
                        <label for="tanggalSampai">Sampai</label>
                        <input type="date" id="tanggalSampai" name="sampai" value="{{ $sampai }}" required>
                    </div>
                </div>

                <div class="wadah-terapkan">
                    <button type="submit" id="tombolTerapkan" class="tombol-terapkan">Terapkan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const overlay = document.getElementById('overlayPopup');

        function cekRentang() {
            if (document.getElementById('tanggalDari').value > document.getElementById('tanggalSampai').value) {
                alert("Tanggal 'Dari' tidak boleh melewati tanggal 'Sampai'!");
                return false;
            }
            return true;
        }

        function bukaPopupTanggal() {
            overlay.style.display = 'flex';
        }

        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) {
                overlay.style.display = 'none';
            }
        });
    </script>
@endpush