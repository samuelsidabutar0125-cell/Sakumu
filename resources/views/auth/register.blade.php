@extends('layouts.dasar')
@section('judul', 'Daftar')
@section('isi')
    <h1>Daftar Akun</h1>
    <form method="POST" action="{{ route('register.proses') }}">
        @csrf
        <label>Nama lengkap
            <input type="text" name="name" value="{{ old('name') }}" required>
        </label>
        <label>Email
            <input type="email" name="email" value="{{ old('email') }}" required>
        </label>
        <label>Kata sandi (minimal 8 karakter dan ada simbol)
            <input type="password" name="password" required>
        </label>
        <p><button type="submit">Daftar</button></p>
    </form>
    <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection
