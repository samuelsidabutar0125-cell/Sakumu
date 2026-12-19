<input type="checkbox" id="toggle-sidebar" class="saklar-bilah-samping">

<div class="kotak-bilah-samping">
    <div class="sidebar-atas">
        <h3>Sidebar Navigation</h3>
        <ul>
            <li>
                <a href="{{ route('dashboard') }}">
                    <img src="{{ asset('assets/home.png') }}" alt="beranda">
                    <span>Beranda</span>
                </a>
            </li>
            <li>
                <a href="{{ route('analisis.index') }}">
                    <img src="{{ asset('assets/analisis1.png') }}" alt="analisis">
                    <span>Analisis</span>
                </a>
            </li>
            <li>
                <a href="{{ route('transaksi.create') }}">
                    <img src="{{ asset('assets/kategori1.png') }}" alt="kategori">
                    <span>Kategori</span>
                </a>
            </li>
            <li>
                <a href="{{ route('riwayat.index') }}">
                    <img src="{{ asset('assets/riwayat1.png') }}" alt="riwayat">
                    <span>Riwayat</span>
                </a>
            </li>
            <li>
                <details class="menu-profil">
                    <summary class="pemicu-profil">
                        <span class="kiri-profil">
                            <img src="{{ asset('assets/profil1.png') }}" alt="profil">
                            <span>Profil</span>
                        </span>
                        <img src="{{ asset('assets/panah bawah1.png') }}" alt="" class="panah-bawah">
                    </summary>
                    <ul class="submenu-profil">
                        <li><a href="{{ route('profil.show') }}">Data Pribadi</a></li>
                        <li><a href="{{ route('profil.show') }}">Ganti Akun</a></li>
                    </ul>
                </details>
            </li>
        </ul>
    </div>

    <div class="sidebar-bawah">
        <form method="POST" action="{{ route('logout') }}" style="margin: 0; width: 100%;">
            @csrf
            <button type="submit" class="btn-keluar" style="background: none; border: none; width: 100%; cursor: pointer; text-align: left;">
                <img src="{{ asset('assets/keluar1.png') }}" alt="keluar">
                <span>keluar</span>
            </button>
        </form>
    </div>
</div>

<label for="toggle-sidebar" class="lapisan-sidebar" aria-label="Tutup sidebar"></label>