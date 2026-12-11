{{-- LAYOUT SEMENTARA (polos) dari Samuel supaya backend bisa dicoba di browser.
     Wiwin dan Kiel akan menggantinya dengan tampilan Sakumu yang asli. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul') - Sakumu</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 760px; margin: 24px auto; padding: 0 16px; }
        nav a { margin-right: 12px; }
        .sukses { background: #e3f4e8; padding: 8px 12px; margin: 12px 0; }
        .galat { background: #fde8e8; padding: 8px 12px; margin: 12px 0; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
        label { display: block; margin-top: 10px; }
    </style>
</head>
<body>
    @auth
        <nav>
            <a href="{{ route('dashboard') }}">Beranda</a>
            <a href="{{ route('transaksi.create') }}">Tambah Transaksi</a>
            <a href="{{ route('riwayat.index') }}">Riwayat</a>
            <a href="{{ route('analisis.index') }}">Analisis</a>
            <a href="{{ route('saldo.create') }}">Isi Saldo</a>
            <a href="{{ route('profil.show') }}">Profil</a>
            <form action="{{ route('logout') }}" method="POST" style="display:inline">
                @csrf
                <button type="submit">Keluar</button>
            </form>
        </nav>
        <hr>
    @endauth

    @if (session('sukses'))
        <div class="sukses">{{ session('sukses') }}</div>
    @endif

    @if ($errors->any())
        <div class="galat">
            <ul>
                @foreach ($errors->all() as $pesan)
                    <li>{{ $pesan }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('isi')
</body>
</html>
