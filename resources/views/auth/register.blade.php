<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Dompet Sakumu</title>
    <link rel="stylesheet" href="{{ asset('css/Daftar akun.css') }}">
  </head>
  <body>
    <div class="kartu-daftar">
      <img src="{{ asset('assets/logo biasa.png') }}" alt="logo biasa" class="logo-daftar">
      <h2>BUAT AKUN BARU</h2>
      <p class="subjudul-daftar">Mulai Kelola Keuanganmu dengan mudah</p>

      <form method="POST" action="{{ route('register.proses') }}">
        @csrf

        <label for="nama-lengkap">Nama Lengkap Pengguna</label>
        <div class="input-box">
          <img src="{{ asset('assets/nama.png') }}" alt="ikon nama lengkap">
          <input type="text" id="nama-lengkap" name="name" value="{{ old('name') }}" placeholder="Masukkan Nama Lengkap Anda" required>
        </div>
        @error('name')
          <small style="color: #e74c3c; display: block; margin-top: -8px; margin-bottom: 10px;">{{ $message }}</small>
        @enderror

        <label for="email">Email</label>
        <div class="input-box">
          <img src="{{ asset('assets/email.png') }}" alt="ikon Email">
          <input type="email" id="email" name="email" value="{{ old('email') }}" placeholder="Masukkan Email Yang Aktif" required>
        </div>
        @error('email')
          <small style="color: #e74c3c; display: block; margin-top: -8px; margin-bottom: 10px;">{{ $message }}</small>
        @enderror

        <label for="kata-sandi">Kata Sandi</label>
        <div class="input-box">
          <img src="{{ asset('assets/gembok.png') }}" alt="ikon kata sandi">
          <input type="password" id="kata-sandi" name="password" placeholder="Min. 8 karakter, gunakan simbol" required>
          <button
            type="button"
            class="toggle-sandi"
            onclick="kataSandi()"
            aria-label="Tampilkan atau sembunyikan kata sandi">
            <img src="{{ asset('assets/mata-tutup.png') }}" alt="toggle kata sandi" id="gambar-mata">
          </button>
        </div>
        @error('password')
          <small style="color: #e74c3c; display: block; margin-top: -8px; margin-bottom: 10px;">{{ $message }}</small>
        @enderror

        <button type="submit" class="tombol-daftar-sekarang">
          Daftar Sekarang
        </button>
      </form>

      <p class="teks-masuk">
        Sudah punya akun? <a href="{{ route('login') }}">Login</a>
      </p>
    </div>

    <script>
      function kataSandi() {
        const input = document.getElementById('kata-sandi');
        const mata = document.getElementById('gambar-mata');
        if (input.type === 'password') {
          input.type = 'text';
          mata.src = "{{ asset('assets/mata-buka.png') }}";
        } else {
          input.type = 'password';
          mata.src = "{{ asset('assets/mata-tutup.png') }}";
        }
      }
    </script>
  </body>
</html>