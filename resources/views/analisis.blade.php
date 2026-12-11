@extends('layouts.dasar')
@section('judul', 'Analisis')
@section('isi')
    <h1>Analisis Keuangan</h1>

    <form method="GET" action="{{ route('analisis.index') }}">
        <label>Dari <input type="date" name="dari" value="{{ $dari }}"></label>
        <label>Sampai <input type="date" name="sampai" value="{{ $sampai }}"></label>
        <p><button type="submit">Terapkan</button></p>
    </form>

    <h2>Total Pengeluaran Seluruh Kategori: Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h2>

    <table>
        <tr><th>Kategori</th><th>Nominal Pengeluaran</th></tr>
        @forelse ($rincian as $baris)
            <tr>
                <td>{{ $baris['kategori'] }}</td>
                <td>Rp {{ number_format($baris['total'], 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="2">Belum ada pengeluaran pada rentang tanggal ini.</td></tr>
        @endforelse
    </table>
@endsection
