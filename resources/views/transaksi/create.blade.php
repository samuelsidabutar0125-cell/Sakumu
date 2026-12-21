@extends('layouts.app')
@section('hide_sidebar', true)

@section('title', 'Tambah Transaksi Baru - Dompet SakuKu')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/kategori.css') }}">
@endpush

@section('content')
    <main class="area-utama">
        <section class="kotak-transaksi">
            <h1>Tambah Transaksi Baru</h1>

            <div class="grup-kategori">
                <label class="judul-bagian">Pilih kategori</label>
                <div class="daftar-kategori">
                    @foreach ($daftarKategori as $kat)
                        <button type="button" class="item-kategori {{ old('kategori_id') == $kat->id ? 'aktif' : '' }}" data-id="{{ $kat->id }}">
                            <img src="{{ asset('assets/'.$kat->ikon()) }}" alt="{{ $kat->label() }}">
                            <span>{!! str_replace(['/', 'kebutuhan '], ['/<br>', 'kebutuhan<br>'], e($kat->label())) !!}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <form id="formTransaksi" class="form-transaksi" method="POST" action="{{ route('transaksi.store') }}">
                @csrf
                <input type="hidden" id="kategori_id" name="kategori_id" value="{{ old('kategori_id') }}">

                <div class="baris-input">
                    <div class="kolom-input">
                        <label for="keterangan">Keterangan Tambahan</label>
                        <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan') }}" class="input-keterangan" maxlength="255" placeholder="Misal : makan siang">
                    </div>

                    <div class="kolom-input">
                        <label for="nominal">Nominal Rupiah</label>
                        <input type="text" id="nominal" name="nominal" value="{{ old('nominal') ? number_format((int) old('nominal'), 0, ',', '.') : '' }}" class="input-nominal" inputmode="numeric" placeholder="RP 30.000">
                    </div>
                </div>

                <div class="aksi-transaksi">
                    <button type="submit" class="tombol-simpan">Simpan Transaksi</button>
                    <a href="{{ route('dashboard') }}" class="tombol-batal">Batal</a>
                </div>
            </form>
        </section>
    </main>

    <!-- Notifikasi saat saldo habis -->
    <div id="modalSaldoHabis" class="lapisan-modal" @if ($saldoHabis) style="display: flex;" @endif>
        <div class="isi-modal">
            <span class="tombol-tutup" onclick="tutupModal('modalSaldoHabis')">X</span>
            <div class="notif-card gagal">
                <img src="{{ asset('assets/dompet marah.png') }}" alt="Dompet marah">
                <h4 class="notif-title">Saldo Habis</h4>
                <p class="notif-desc">Kamu sadar gak sih, Saldo kamu saat ini Rp0?</p>
            </div>
        </div>
    </div>

    <!-- Notifikasi saat nominal melebihi saldo -->
    <div id="modalSaldoKurang" class="lapisan-modal" @if ($errors->has('saldo') && ! $saldoHabis) style="display: flex;" @endif>
        <div class="isi-modal">
            <span class="tombol-tutup" onclick="tutupModal('modalSaldoKurang')">X</span>
            <div class="notif-card gagal">
                <img src="{{ asset('assets/dompet sedih.png') }}" alt="Dompet sedih">
                <h4 class="notif-title">Saldo Tidak Cukup</h4>
                <p class="notif-desc">Maaf saldo anda tidak cukup!</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const tombolKategori = document.querySelectorAll('.item-kategori');
        tombolKategori.forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                tombolKategori.forEach(t => t.classList.remove('aktif'));
                tombol.classList.add('aktif');
                document.getElementById('kategori_id').value = tombol.dataset.id;
            });
        });

        const inputNominal = document.getElementById('nominal');
        inputNominal.addEventListener('input', function () {
            const angka = this.value.replace(/\D/g, '');
            this.value = angka ? Number(angka).toLocaleString('id-ID') : '';
        });

        // Aturan: pilih kategori dulu, baru boleh mengisi keterangan dan nominal
        const inputKategori = document.getElementById('kategori_id');
        const kolomIsian = [document.getElementById('keterangan'), inputNominal];
        const pesanPilihKategori = 'Mohon pilih kategori dulu sebelum melanjutkan!';

        function aturKunci() {
            kolomIsian.forEach(kolom => kolom.readOnly = !inputKategori.value);
        }

        kolomIsian.forEach(function (kolom) {
            kolom.addEventListener('focus', function () {
                if (!inputKategori.value) {
                    kolom.blur();
                    alert(pesanPilihKategori);
                }
            });
        });

        tombolKategori.forEach(tombol => tombol.addEventListener('click', aturKunci));

        document.getElementById('formTransaksi').addEventListener('submit', function (e) {
            if (!inputKategori.value) {
                e.preventDefault();
                alert(pesanPilihKategori);
            }
        });

        aturKunci();

        function tutupModal(id) {
            document.getElementById(id).style.display = 'none';
        }
    </script>
@endpush