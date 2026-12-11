@extends('layouts.dasar')
@section('judul', 'Riwayat')
@section('isi')
    <h1>Riwayat Transaksi</h1>

    <form method="GET" action="{{ route('riwayat.index') }}">
        <label>Bulan:
            <select name="bulan" onchange="this.form.submit()">
                @foreach ($daftarBulan as $b)
                    <option value="{{ $b }}" @selected($b === $bulan)>{{ \App\Support\Bulan::label($b) }}</option>
                @endforeach
            </select>
        </label>
        <noscript><button type="submit">Tampilkan</button></noscript>
    </form>

    <h2>{{ $labelBulan }}</h2>
    <table>
        <tr><th>Tanggal</th><th>Keterangan</th><th>Kategori</th><th>Jenis</th><th>Nominal</th></tr>
        @forelse ($transaksi as $t)
            <tr>
                <td>{{ $t->tanggal->format('d/m/Y') }}</td>
                <td>{{ $t->keterangan }}</td>
                <td>{{ $t->kategori->nama_kategori ?? '-' }}</td>
                <td>{{ $t->jenis }}</td>
                <td>{{ $t->jenis === 'pemasukan' ? '+' : '-' }}Rp {{ number_format($t->nominal, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada riwayat transaksi</td></tr>
        @endforelse
    </table>
@endsection
