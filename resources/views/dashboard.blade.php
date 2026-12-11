@extends('layouts.dasar')
@section('judul', 'Beranda')
@section('isi')
    <h1>Halo, {{ $user->name }}</h1>
    <p>{{ now()->translatedFormat('l, d F Y') }}</p>

    <p>
        Dompet: <strong>{{ $saldoRendah ? 'SEDIH (saldo di bawah batas)' : 'SENANG' }}</strong><br>
        Notifikasi: <strong>{{ $notifSukses ? 'Selamat! Kamu berhasil berhemat.' : 'Saldo habis, atur ulang pengeluaranmu.' }}</strong>
    </p>

    <table>
        <tr><th>Total saldo</th><th>Total pemasukan</th><th>Total pengeluaran</th></tr>
        <tr>
            <td>Rp {{ number_format($saldo, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</td>
            <td>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</td>
        </tr>
    </table>

    <h2>Riwayat terbaru</h2>
    <table>
        <tr><th>Tanggal</th><th>Keterangan</th><th>Kategori</th><th>Nominal</th></tr>
        @forelse ($riwayatTerbaru as $t)
            <tr>
                <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                <td>{{ $t->keterangan }}</td>
                <td>{{ $t->kategori->nama_kategori ?? '-' }}</td>
                <td>-Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada transaksi.</td></tr>
        @endforelse
    </table>
    <p><a href="{{ route('riwayat.index') }}">Lihat semua</a></p>
@endsection
