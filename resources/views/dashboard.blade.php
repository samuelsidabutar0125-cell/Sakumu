<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Dompet Sakumu</title>
    <link rel="stylesheet" href="{{ asset('css/dashsboard.css') }}">
</head>
<body>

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

    <div class="main-content">

        <div class="topbar-atas">
            <label for="toggle-sidebar" class="hamburger-btn" aria-label="Buka atau tutup sidebar">
                <img src="{{ asset('assets/menu sidebar.png') }}" alt="menu">
            </label>
        </div>

        <div class="kotak-kepala">
            <div>
                <h2>Halo, <span id="nama-lengkap">{{ $user->name }}</span></h2>
                <p id="tanggal-hari-ini">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</p>
            </div>

            <button type="button" onclick="bukaNotifikasi()" class="notif-btn" aria-label="Buka notifikasi">
                <img src="{{ asset('assets/lonceng (2).png') }}" alt="notifikasi">
                <span id="badge-notif" class="badge-notif" style="display: inline-block;"></span>
            </button>

            <div id="modalNotifikasi" class="lapisan-modal">
                <div class="isi-modal">
                    <span class="tombol-tutup" onclick="tutupNotifikasi()">X</span>

                    @if ($notifSukses)
                        <div id="notif-sukses" class="notif-card sukses" style="display: block;">
                            <img src="{{ asset('assets/piala.png') }}" alt="Trophy">
                            <h4 class="notif-title">Penghargaan Berhemat</h4>
                            <p class="notif-desc">Selamat! Anda berhasil menuntaskan misi berhemat bulan ini. Pertahankan kebiasaan baikmu untuk bulan berikutnya.</p>
                        </div>
                    @else
                        <div id="notif-gagal" class="notif-card gagal" style="display: block;">
                            <img src="{{ asset('assets/dompet sedih.png') }}" alt="Sad Wallet">
                            <h4 class="notif-title">Pengeluaran Melebihi Batas</h4>
                            <p class="notif-desc">
                                {{ $saldoHabis ? 'Saldo bulan ini sudah habis! Yuk atur ulang strategi pengeluaranmu.' : 'Sisa saldo bulan ini di bawah Rp 100.000. Yuk hemat sampai akhir bulan!' }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="ringkasan-box">
            <h3>Ringkasan Saldo</h3>
            <div class="grid-kartu">

                <div class="kartu-item kartu-saldo">
                    @if ($notifSukses)
                        <img id="ikon-saldo" src="{{ asset('assets/dompet senang.png') }}" alt="Saldo">
                    @elseif ($saldoRendah)
                        <img id="ikon-saldo" src="{{ asset('assets/dompet sedih.png') }}" alt="Saldo">
                    @else
                        <img id="ikon-saldo" src="{{ asset('assets/dompet marah.png') }}" alt="Saldo">
                    @endif
                    <div class="kartu-teks">
                        <p>Total Saldo Saat Ini</p>
                        <strong>RP <span id="total-saldo">{{ number_format($saldo, 0, ',', '.') }}</span></strong>
                    </div>
                </div>

                <div class="kartu-item kartu-pemasukan">
                    <img src="{{ asset('assets/pemasukan.png') }}" alt="Pemasukan">
                    <div class="kartu-teks">
                        <p>Total Pemasukan Bulan Ini</p>
                        <strong>RP <span id="total-pemasukan">{{ number_format($totalPemasukan, 0, ',', '.') }}</span></strong>
                    </div>
                </div>

                <div class="kartu-item kartu-pengeluaran">
                    <img src="{{ asset('assets/pengeluaran.png') }}" alt="Pengeluaran">
                    <div class="kartu-teks">
                        <p>Total Pengeluaran Bulan Ini</p>
                        <strong>RP <span id="total-pengeluaran">{{ number_format($totalPengeluaran, 0, ',', '.') }}</span></strong>
                    </div>
                </div>

            </div>
        </div>

        <div class="tabel-box">
            <h3>Riwayat Transaksi Terakhir</h3>
            <table>
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Keterangan</th>
                        <th>Kategori</th>
                        <th>Nominal</th>
                    </tr>
                </thead>
                <tbody id="isiRiwayat">
                    @forelse ($riwayatHariIni as $item)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                            <td>{{ $item->keterangan }}</td>
                            <td>{{ $item->kategori->nama_kategori ?? 'Lainnya' }}</td>
                            <td>Rp {{ number_format($item->nominal, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center;">Belum ada transaksi hari ini</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function bukaNotifikasi() {
            document.getElementById('modalNotifikasi').style.display = 'flex';
        }
        function tutupNotifikasi() {
            document.getElementById('modalNotifikasi').style.display = 'none';
        }
        window.addEventListener('click', function (e) {
            const modal = document.getElementById('modalNotifikasi');
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    </script>
</body>
</html>