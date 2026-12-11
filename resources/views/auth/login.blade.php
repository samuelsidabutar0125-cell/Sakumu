@extends('layouts.dasar')
@section('judul', 'Masuk')
@section('isi')
    <h1>Selamat Datang Kembali!</h1>
    <form method="POST" action="{{ route('login.proses') }}">
        @csrf
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        <label>Kata sandi
            <input type="password" name="password" required>
        </label>
        <p><button type="submit">Masuk</button></p>
    </form>
    <p>Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection
