<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi Baru - Dompet SakuKu</title>
    <link rel="stylesheet" href="{{ asset('css/kategori.css') }}">
</head>
<body>

    <main class="area-utama">
        <section class="kotak-transaksi">
            <h1>Tambah Transaksi Baru</h1>

            @php
                $ikonKategori = [
                    'Makanan/Minuman' => 'makanan.png',
                    'Transportasi' => 'transportasi.png',
                    'Pendidikan/Tugas' => 'pendidikan.png',
                    'Tempat Tinggal' => 'tempat tinggal.png',
                    'Kebutuhan Lainnya' => 'lainnya.png',
                ];
            @endphp

            <div class="grup-kategori">
                <label class="judul-bagian">Pilih kategori</label>
                <div class="daftar-kategori">
                    @foreach ($daftarKategori as $kat)
                        @php
                            $gambar = $ikonKategori[$kat->nama_kategori] ?? 'lainnya.png';
                        @endphp
                        <button
                            type="button"
                            class="item-kategori {{ old('kategori_id') == $kat->id ? 'aktif' : '' }}"
                            data-id="{{ $kat->id }}"
                            onclick="pilihKategori(this)">
                            <img src="{{ asset('assets/' . $gambar) }}" alt="{{ $kat->nama_kategori }}">
                            <span>{!! str_replace('/', '/<br>', e($kat->nama_kategori)) !!}</span>
                        </button>
                    @endforeach
                </div>
                @error('kategori_id')
                    <small style="color: #e74c3c; display: block; margin-top: 6px;">{{ $message }}</small>
                @enderror
            </div>

            <form id="formTransaksi" class="form-transaksi" method="POST" action="{{ route('transaksi.store') }}">
                @csrf
                <input type="hidden" id="kategori_id" name="kategori_id" value="{{ old('kategori_id') }}">

                <div class="baris-input">
                    <div class="kolom-input">
                        <label for="keterangan">Keterangan Tambahan</label>
                        <input
                            type="text"
                            id="keterangan"
                            name="keterangan"
                            value="{{ old('keterangan') }}"
                            class="input-keterangan"
                            placeholder="Misal : makan siang"
                            required>
                        @error('keterangan')
                            <small style="color: #e74c3c; display: block; margin-top: 4px;">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="kolom-input">
                        <label for="nominal">Nominal Rupiah</label>
                        <input
                            type="text"
                            id="nominal"
                            name="nominal"
                            value="{{ old('nominal') }}"
                            class="input-nominal"
                            inputmode="numeric"
                            placeholder="RP 30.000"
                            required>
                        @error('nominal')
                            <small style="color: #e74c3c; display: block; margin-top: 4px;">{{ $message }}</small>
                        @enderror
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
    <div id="modalSaldoHabis" class="lapisan-modal" style="{{ session('saldo_habis') ? 'display: flex;' : '' }}">
        <div class="isi-modal">
            <span class="tombol-tutup" onclick="tutupSaldoHabis()">X</span>
            <div class="notif-card gagal" style="display: block;">
                <img src="{{ asset('assets/dompet marah.png') }}" alt="Dompet marah">
                <h4 class="notif-title">Saldo Habis</h4>
                <p class="notif-desc">Kamu sadar gak sih, Saldo kamu saat ini Rp0?</p>
            </div>
        </div>
    </div>

    <!-- Notifikasi saat nominal melebihi saldo -->
    <div id="modalSaldoKurang" class="lapisan-modal" style="{{ session('saldo_kurang') || $errors->has('saldo') ? 'display: flex;' : '' }}">
        <div class="isi-modal">
            <span class="tombol-tutup" onclick="tutupSaldoKurang()">X</span>
            <div class="notif-card gagal" style="display: block;">
                <img src="{{ asset('assets/dompet sedih.png') }}" alt="Dompet sedih">
                <h4 class="notif-title">Saldo Tidak Cukup</h4>
                <p class="notif-desc">{{ $errors->first('saldo') ?: 'Maaf saldo anda tidak cukup!' }}</p>
            </div>
        </div>
    </div>

    <script>
        function pilihKategori(tombol) {
            document.querySelectorAll('.item-kategori').forEach(btn => btn.classList.remove('aktif'));
            tombol.classList.add('aktif');
            document.getElementById('kategori_id').value = tombol.dataset.id;
        }

        const inputNominal = document.getElementById('nominal');
        inputNominal.addEventListener('input', function () {
            const angka = this.value.replace(/\D/g, '');
            this.value = angka ? Number(angka).toLocaleString('id-ID') : '';
        });

        function tutupSaldoHabis() {
            document.getElementById('modalSaldoHabis').style.display = 'none';
        }
        function tutupSaldoKurang() {
            document.getElementById('modalSaldoKurang').style.display = 'none';
        }
    </script>
</body>
</html>