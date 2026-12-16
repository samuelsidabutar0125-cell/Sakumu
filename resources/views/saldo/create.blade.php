<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Isi Saldo - Dompet Sakumu</title>
    <link rel="stylesheet" href="{{ asset('css/isi saldo.css') }}">
  </head>
  <body>
    <main class="halaman-isi-saldo">
      <h1>Bulan Baru Semangat Baru</h1>
      <p class="subjudul-saldo">Yuk kontrol keuanganmu biar dompet aman sampai akhir bulan.</p>

      @if (session('sukses'))
        <p style="color: green; font-size: 13px; text-align: center; margin-bottom: 10px;">
          {{ session('sukses') }}
        </p>
      @endif

      <form method="POST" action="{{ route('saldo.store') }}">
        @csrf

        <select id="bulan-saldo" name="bulan" required>
          @foreach ($opsiBulan as $kode => $label)
            <option value="{{ $kode }}" {{ old('bulan', $bulanIni) === $kode ? 'selected' : '' }}>
              {{ $label }}
            </option>
          @endforeach
        </select>
        @error('bulan')
          <small style="color: #e74c3c; display: block; margin-top: 4px; margin-bottom: 10px;">{{ $message }}</small>
        @enderror

        <label for="nominal-saldo">Masukkan nominal uang saku bulanan dari orangmu untuk mulai mencatat.</label>

        <div class="kotak-nominal">
          <span class="awalan-rp">RP</span>
          <input type="text" id="nominal-saldo" name="nominal" value="{{ old('nominal') }}" inputmode="numeric" placeholder="3.000.000" required>
        </div>
        @error('nominal')
          <small style="color: #e74c3c; display: block; margin-top: -6px; margin-bottom: 10px;">{{ $message }}</small>
        @enderror

        <button type="submit" class="tombol-mulai-catat" style="border: none; cursor: pointer; width: 100%;">
          Mulai Catat Bulan Ini
        </button>
      </form>

      <div class="kotak-tips">
        <img src="{{ asset('assets/lampu.png') }}" alt="ikon lampu tips" class="ikon-tips">
        <p>Uang Saku bukan cuma untuk dihabiskan tapi untuk dikelola biar rencana jalan terus.</p>
      </div>
    </main>

    <script>
      // Format pemisah ribuan otomatis (3.000.000) saat mengetik — backend SaldoRequest otomatis membersihkan titiknya
      const inputNominal = document.getElementById('nominal-saldo');
      inputNominal.addEventListener('input', function () {
        const angka = this.value.replace(/\D/g, '');
        this.value = angka ? Number(angka).toLocaleString('id-ID') : '';
      });
    </script>
  </body>
</html>