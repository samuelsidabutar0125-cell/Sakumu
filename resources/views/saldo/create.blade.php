@extends('layouts.dasar')
@section('judul', 'Isi Saldo')
@section('isi')
    <h1>Isi Uang Saku Bulanan</h1>
    <form method="POST" action="{{ route('saldo.store') }}">
        @csrf
        <label>Bulan
            <select name="bulan">
                @foreach ($opsiBulan as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(old('bulan', $bulanIni) === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
        </label>
        <label>Nominal (Rp)
            <input type="text" name="nominal" value="{{ old('nominal') }}" placeholder="1.500.000" required>
        </label>
        <p><button type="submit">Simpan</button></p>
    </form>
@endsection
