<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Onboarding Sakumu</title>
    <link rel="stylesheet" href="{{ asset('css/onboarding.css') }}"/>
  </head>
  <body>
    <div class="halaman-utama">
      <div class="info-utama">
        <h1>Mari Atur Keuanganmu <br>Lebih Mudah & Bijak</h1>
        <p>Solusi praktis pencatat keuangan mahasiswa untuk mengontrol anggaran<br>makanan transport dan kebutuhan harian dengan mudah.</p>
        <img
          src="{{ asset('assets/gambar 2 orang.png') }}"
          alt="Dua mahasiswa memegang ponsel"
        />
      </div>

      <div class="kolom-kanan">
        {{-- .nav-atas ganda mengikuti frontend asli (memengaruhi jarak tombol) --}}
        <div class="nav-atas">
        <div class="nav-atas">
          <a href="{{ route('login') }}" class="tombol-login">
            <img src="{{ asset('assets/masuk.png') }}" alt="masuk" />
            <span>login</span>
          </a>

          <a href="{{ route('register') }}" class="tombol-daftar">
            <img src="{{ asset('assets/akun.png') }}" alt="daftar akun" />
            <span>Daftar akun</span>
          </a>
        </div>
        </div>

        <div class="fitur-slider">
          <div class="fitur-card">
            <img src="{{ asset('assets/onboarding1.png') }}" alt="keranjang belanja" />
            <h2>Catat Pengeluaran Harian</h2>
            <p>Kelompokkan setiap pengeluaran mulai dari<br>makanan transportasi hingga kebutuhan lainnya<br>dengan cepat.</p>
            <div class="titik-indikator">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>

          <div class="fitur-card">
            <img src="{{ asset('assets/onboarding2.png') }}" alt="layar grafik keuangan dan analisis pengeluaran" />
            <h2>Pantau Grafik Keuangan</h2>
            <p>Lihat ringkasan dan grafik pengeluaran<br>secara visual agar kondisi keuanganmu<br>tetap terkontrol dengan aman.</p>
            <div class="titik-indikator">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>

          <div class="fitur-card">
            <img src="{{ asset('assets/onboarding3.png') }}" alt="target panah dan celengan untuk rencana finansial">
            <h2>Capai Target Finansial</h2>
            <p>Atur rencana anggaran lebih bijak<br>dan wujudkan impian finansial<br>kuliahmu tanpa cemas.</p>
            <div class="titik-indikator">
              <span></span>
              <span></span>
              <span></span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="{{ asset('js/onboarding.js') }}"></script>
  </body>
</html>