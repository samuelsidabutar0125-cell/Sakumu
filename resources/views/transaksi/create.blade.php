@extends('layouts.dasar')
@section('judul', 'Tambah Transaksi')
@section('isi')
    <h1>Tambah Transaksi Baru</h1>
    <form method="POST" action="{{ route('transaksi.store') }}">
        @csrf
        <p>Pilih kategori:</p>
        @foreach ($daftarKategori as $k)
            <label>
                <input type="radio" name="kategori_id" value="{{ $k->id }}" @checked(old('kategori_id') == $k->id)>
                {{ $k->nama_kategori }}
            </label>
        @endforeach
        <label>Keterangan (boleh kosong)
            <input type="text" name="keterangan" value="{{ old('keterangan') }}" placeholder="Misal: makan siang">
        </label>
        <label>Nominal (Rp)
            <input type="text" name="nominal" value="{{ old('nominal') }}" placeholder="30.000" required>
        </label>
        <p><button type="submit">Simpan Transaksi</button></p>
    </form>
@endsection
