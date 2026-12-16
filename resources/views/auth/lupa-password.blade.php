<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - Dompet Sakumu</title>
    <link rel="stylesheet" href="{{ asset('css/lupa password.css') }}">
  </head>
  <body>
    <main class="kartu-lupa-sandi">
      <section id="langkah-email">
        <h2>LUPA PASSWORD</h2>
        <p class="deskripsi-langkah">
          Masukkan email yang terdaftar. Kami akan mengirimkan kode verifikasi ke email Anda.
        </p>

        <form method="POST" action="{{ route('password.email') }}">
          @csrf

          <label for="email-reset">Email</label>
          <input type="email" id="email-reset" name="email" value="{{ old('email') }}" placeholder="nama@email.com" required>

          @error('email')
            <p id="pesan-status" class="pesan-status" style="color: #e74c3c;">{{ $message }}</p>
          @enderror

          <button type="submit" id="btn-kirim-kode" class="tombol-utama" style="border: none; cursor: pointer; width: 100%;">
            Kirim Kode
          </button>
        </form>

        <div class="baris-bawah">
          Kembali ke <a href="{{ route('login') }}">Login</a>
        </div>
      </section>
    </main>
  </body>
</html>