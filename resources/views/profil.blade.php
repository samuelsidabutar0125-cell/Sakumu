@extends('layouts.dasar')
@section('judul', 'Profil')
@section('isi')
    <h1>Data Pribadi</h1>
    <p>Nama: <strong>{{ $user->name }}</strong></p>
    <p>Email: <strong>{{ $user->email }}</strong></p>
    <p>Avatar saat ini: <strong>{{ $user->avatar ?? 'belum dipilih' }}</strong></p>

    <form method="POST" action="{{ route('profil.avatar') }}">
        @csrf
        @method('PUT')
        @foreach ($daftarAvatar as $a)
            <label>
                <input type="radio" name="avatar" value="{{ $a }}" @checked($user->avatar === $a)>
                {{ $a }}
            </label>
        @endforeach
        <p><button type="submit">Simpan Avatar</button></p>
    </form>
@endsection
