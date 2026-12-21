<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Dompet Sakumu</title>
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="kartu-login">
        <img src="{{ asset('assets/logo emas.png') }}" alt="logo emas" class="logo-login">
        <h2>MASUK KE AKUN ANDA</h2>

        <form id="form-login" method="POST" action="{{ route('login.proses') }}">
            @csrf

            <label for="email">Email</label>
            <div class="input-box">
                <img src="{{ asset('assets/email.png') }}" alt="ikon Email">
                <input type="email" id="email" name="email" value="{{ old('email', session('email_akun')) }}" placeholder="Masukkan Email Yang Aktif" required>
            </div>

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

            <div class="baris-lupa-sandi">
                <a href="{{ route('password.request') }}" class="lupa-sandi">Lupa Password?</a>
            </div>

            <button type="submit" class="tombol-masuk">Masuk</button>
        </form>

        <p class="teks-daftar">
            Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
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
    @include('partials.pesan')
</body>
</html>