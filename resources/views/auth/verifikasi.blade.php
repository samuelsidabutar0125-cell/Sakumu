<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Verifikasi - Dompet Sakumu</title>
    <link rel="stylesheet" href="{{ asset('css/verifikasi.css') }}" />
  </head>
  <body>
    <main class="kartu-verifikasi">
      <h2>MASUKKAN KODE VERIFIKASI</h2>
      <p class="deskripsi-langkah">
        Masukkan 6 digit kode verifikasi yang dikirim ke
        <strong id="tujuan-email">{{ $email }}</strong>. Berlaku selama 5 menit.
      </p>

      @if (session('otp_demo'))
        <p style="background: #eef6ff; color: #1d4ed8; padding: 8px 12px; border-radius: 8px; font-size: 13px; text-align: center; margin-bottom: 12px;">
          Kode OTP (Mode Pengembangan): <strong>{{ session('otp_demo') }}</strong>
        </p>
      @endif

      <form id="form-verifikasi" method="POST" action="{{ route('password.verify') }}">
        @csrf
        <input type="hidden" name="otp" id="otp-gabungan">

        <div class="deretan-kode-6">
          <input type="text" class="kotak-kode" maxlength="1" inputmode="numeric" required>
          <input type="text" class="kotak-kode" maxlength="1" inputmode="numeric" required>
          <input type="text" class="kotak-kode" maxlength="1" inputmode="numeric" required>
          <input type="text" class="kotak-kode" maxlength="1" inputmode="numeric" required>
          <input type="text" class="kotak-kode" maxlength="1" inputmode="numeric" required>
          <input type="text" class="kotak-kode" maxlength="1" inputmode="numeric" required>
        </div>

        <p id="info-waktu" class="info-waktu">
          Sisa waktu: <span id="teks-timer">05:00</span>
        </p>

        <p id="pesan-status" class="pesan-status">{{ $errors->first('otp') ?: $errors->first('email') }}</p>

        <button type="submit" id="btn-verifikasi-kode" class="tombol-utama" style="font-family: inherit;">
          Verifikasi
        </button>
      </form>

      <div class="baris-kirim-ulang">
        <span class="teks-belum-menerima">Belum menerima kode?</span>
        <a href="#" id="btn-kirim-ulang" class="tombol-kirim-ulang" onclick="event.preventDefault(); document.getElementById('form-kirim-ulang').submit();">
          Kirim Ulang
        </a>
        <form id="form-kirim-ulang" method="POST" action="{{ route('password.email') }}" hidden>
          @csrf
          <input type="hidden" name="email" value="{{ $email }}">
        </form>
      </div>

      <div class="baris-bawah">
        <a href="{{ route('password.request') }}" id="link-ganti-email">Ganti Email</a>
      </div>
    </main>

    <script>
      const kotakKode = document.querySelectorAll('.kotak-kode');
      const inputGabungan = document.getElementById('otp-gabungan');

      function perbaruiOtp() {
        inputGabungan.value = Array.from(kotakKode).map(k => k.value).join('');
      }

      kotakKode.forEach((kotak, idx) => {
        kotak.addEventListener('input', function () {
          this.value = this.value.replace(/\D/g, '');
          perbaruiOtp();
          if (this.value && idx < kotakKode.length - 1) {
            kotakKode[idx + 1].focus();
          }
        });

        kotak.addEventListener('keydown', function (e) {
          if (e.key === 'Backspace' && !this.value && idx > 0) {
            kotakKode[idx - 1].focus();
          }
        });

        kotak.addEventListener('paste', function (e) {
          e.preventDefault();
          const teks = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
          teks.split('').forEach((char, i) => {
            if (kotakKode[i]) kotakKode[i].value = char;
          });
          perbaruiOtp();
          const fokusIdx = Math.min(teks.length, kotakKode.length - 1);
          kotakKode[fokusIdx].focus();
        });
      });

      document.getElementById('form-verifikasi').addEventListener('submit', perbaruiOtp);

      // Hitung mundur sesuai masa berlaku kode di server (tidak reset saat halaman dimuat ulang)
      let sisaDetik = {{ $sisaDetik }};
      const teksTimer = document.getElementById('teks-timer');

      function tampilkanSisa() {
        const menit = String(Math.floor(sisaDetik / 60)).padStart(2, '0');
        const detik = String(sisaDetik % 60).padStart(2, '0');
        teksTimer.textContent = `${menit}:${detik}`;
      }

      tampilkanSisa();
      const interval = setInterval(() => {
        sisaDetik = Math.max(0, sisaDetik - 1);
        tampilkanSisa();
        if (sisaDetik === 0) {
          clearInterval(interval);
          document.getElementById('pesan-status').textContent = 'Waktu habis! Silakan klik kirim ulang.';
        }
      }, 1000);
    </script>
  </body>
</html>