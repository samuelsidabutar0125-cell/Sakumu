@extends('layouts.app')

@section('title', 'Dashboard Sakumu')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashsboard.css') }}">
@endpush

@section('content')
    <div class="kotak-kepala">
        <div>
            <h2>Halo, <span id="nama-lengkap">{{ $user->name }}</span></h2>
            <p id="tanggal-hari-ini">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</p>
        </div>

        <button type="button" onclick="bukaNotifikasi()" class="notif-btn" aria-label="Buka notifikasi">
            <img src="{{ asset('assets/lonceng (2).png') }}" alt="notifikasi">
            <span id="badge-notif" class="badge-notif"></span>
        </button>

        <div id="modalNotifikasi" class="lapisan-modal">
            <div class="isi-modal">
                <span class="tombol-tutup" onclick="tutupNotifikasi()">X</span>

                <div id="notif-sukses" class="notif-card sukses" style="display: none;">
                    <img src="{{ asset('assets/piala.png') }}" alt="Trophy">
                    <h4 class="notif-title">Penghargaan Berhemat</h4>
                    <p class="notif-desc">Selamat! Anda berhasil menuntaskan misi berhemat bulan ini. Pertahankan kebiasaan baikmu untuk bulan berikutnya.</p>
                    <p class="notif-periode" style="font-weight: bold;">Periode {{ $periodeSukses }}</p>
                </div>

                <div id="notif-gagal" class="notif-card gagal" style="display: none;">
                    <img src="{{ asset('assets/dompet sedih.png') }}" alt="Sad Wallet">
                    <h4 class="notif-title">Pengeluaran Melebihi Batas</h4>
                    <p class="notif-desc">Sayang sekali pengeluaran bulan ini melebihi batas target. Yuk atur strategi lebih ketat lagi di bulan depan.</p>
                    <p class="notif-periode" style="font-weight: bold;">Periode {{ $periode }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="ringkasan-box">
        <h3>Ringkasan Saldo</h3>
        <div class="grid-kartu">

            <div class="kartu-item kartu-saldo">
                @if ($dompetSedih)
                    <img id="ikon-saldo" src="{{ asset('assets/dompet sedih.png') }}" alt="Saldo di bawah Rp100.000">
                @else
                    <img id="ikon-saldo" src="{{ asset('assets/dompet senang.png') }}" alt="Saldo aman">
                @endif
                <div class="kartu-teks">
                    <p>Total Saldo Saat Ini</p>
                    <strong>RP<span id="total-saldo">{{ number_format($saldo, 0, ',', '.') }}</span></strong>
                </div>
            </div>

            <div class="kartu-item kartu-pemasukan">
                <img src="{{ asset('assets/pemasukan.png') }}" alt="Pemasukan">
                <div class="kartu-teks">
                    <p>Total Pemasukan Bulan Ini</p>
                    <strong>RP<span id="total-pemasukan">{{ number_format($totalPemasukan, 0, ',', '.') }}</span></strong>
                </div>
            </div>

            <div class="kartu-item kartu-pengeluaran">
                <img src="{{ asset('assets/pengeluaran.png') }}" alt="Pengeluaran">
                <div class="kartu-teks">
                    <p>Total Pengeluaran Bulan Ini</p>
                    <strong>RP<span id="total-pengeluaran">{{ number_format($totalPengeluaran, 0, ',', '.') }}</span></strong>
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
                    @php
                        $masuk = $item->jenis === 'pemasukan';
                        $kategori = $masuk ? 'Pemasukan' : ($item->kategori?->label() ?? 'Lainnya');
                        $ikon = $masuk ? 'pemasukan.png' : ($item->kategori?->ikon() ?? 'lainnya.png');
                    @endphp
                    <tr>
                        <td><img src="{{ asset('assets/'.$ikon) }}" alt="{{ $kategori }}" style="width: 22px; height: 22px; object-fit: contain; vertical-align: middle; margin-right: 8px;">{{ $item->waktu() }}</td>
                        <td>{{ $item->keterangan }}</td>
                        <td>{{ $kategori }}</td>
                        <td class="{{ $masuk ? 'nominal-masuk' : 'nominal-keluar' }}">{{ $masuk ? '+' : '-' }}RP {{ number_format($item->nominal, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="text-align: center;">Belum ada transaksi hari ini</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
    <script>
        // Status "sudah dilihat" disimpan per akun dan per periode di browser
        const kunciSukses = @json($periodeSukses ? "sakumu_notif_sukses_{$user->id}_{$periodeSukses}" : null);
        const kunciGagal = @json($notifGagal ? "sakumu_notif_gagal_{$user->id}_{$periode}" : null);

        function sudahDilihat(kunci) {
            try { return localStorage.getItem(kunci) !== null; } catch (e) { return false; }
        }

        function perbaruiBadge() {
            const baru = (kunciSukses && !sudahDilihat(kunciSukses)) || (kunciGagal && !sudahDilihat(kunciGagal));
            document.getElementById('badge-notif').style.display = baru ? 'flex' : 'none';
        }

        function bukaNotifikasi() {
            const sukses = kunciSukses && !sudahDilihat(kunciSukses);
            if (!sukses && !kunciGagal) {
                alert('Belum ada notifikasi baru.');
                return;
            }
            document.getElementById('notif-sukses').style.display = sukses ? 'flex' : 'none';
            document.getElementById('notif-gagal').style.display = kunciGagal ? 'flex' : 'none';
            document.getElementById('modalNotifikasi').style.display = 'flex';
        }

        function tutupNotifikasi() {
            document.getElementById('modalNotifikasi').style.display = 'none';
            try {
                if (kunciSukses) localStorage.setItem(kunciSukses, '1');
                if (kunciGagal) localStorage.setItem(kunciGagal, '1');
            } catch (e) {}
            perbaruiBadge();
        }

        perbaruiBadge();
        if ((kunciSukses && !sudahDilihat(kunciSukses)) || (kunciGagal && !sudahDilihat(kunciGagal))) {
            bukaNotifikasi();
        }
    </script>
@endpush
