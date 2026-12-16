<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Password Baru - Dompet Sakumu</title>
    <link rel="stylesheet" href="{{ asset('css/password_baru.css') }}">
  </head>
  <body>
    <main class="kartu-sandi-baru">
      <h2>Buat Password Baru</h2>
      <p class="deskripsi-langkah">Email terverifikasi. Silakan buat password baru untuk akun Anda.</p>

      <form id="form-sandi-baru" method="POST" action="{{ route('password.update') }}">
        @csrf

        <label for="sandi-baru">Password Baru</label>
        <div class="bungkus-input-sandi">
          <input type="password" id="sandi-baru" name="password" placeholder="Min. 8 karakter, ada simbol" required>
          <button type="button" class="tombol-lihat-sandi" data-target="sandi-baru" onclick="kataSandi('sandi-baru', 'mata-baru')" aria-label="Tampilkan atau sembunyikan password baru">
            <img src="{{ asset('assets/mata-tutup.png') }}" alt="Ikon mata untuk lihat password" class="ikon-mata" id="mata-baru">
          </button>
        </div>

        <label for="konfirmasi-sandi">Konfirmasi Password Baru</label>
        <div class="bungkus-input-sandi">
          <input type="password" id="konfirmasi-sandi" name="password_confirmation" placeholder="Ulangi password baru" required>
          <button type="button" class="tombol-lihat-sandi" data-target="konfirmasi-sandi" onclick="kataSandi('konfirmasi-sandi', 'mata-konfirmasi')" aria-label="Tampilkan atau sembunyikan konfirmasi password baru">
            <img src="{{ asset('assets/mata-tutup.png') }}" alt="Ikon mata untuk lihat konfirmasi password baru" class="ikon-mata" id="mata-konfirmasi">
          </button>
        </div>

        @error('password')
          <p id="pesan-status" class="pesan-status" style="color: #e74c3c;">{{ $message }}</p>
        @enderror

        <button type="submit" id="btn-simpan-sandi" class="tombol-utama">
          Simpan Kata Sandi Baru
        </button>
      </form>
    </main>

    <script>
      function kataSandi(inputId, mataId) {
        const input = document.getElementById(inputId);
        const mata = document.getElementById(mataId);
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