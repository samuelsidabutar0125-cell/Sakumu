@extends('layouts.app')
@section('hide_sidebar', true)

@section('title', 'Data Pribadi Sakumu')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/data pribadi.css') }}">
@endpush

@section('content')
    <div class="halaman-data-pribadi">
        <h1>Data Pribadi</h1>

        <div class="area-foto-profil">
            <img class="foto-profil-aktif {{ $user->avatar ? 'terisi' : '' }}" @if ($user->avatar) src="{{ asset('assets/'.$user->avatar) }}" @endif alt="">

            <button type="button" class="tombol-ubah-foto">
                <img src="{{ asset('assets/camera.png') }}" alt="camera" class="ikon-camera">
                <span>Ubah Foto</span>
            </button>

            <div class="popup-avatar">
                <div class="kotak-popup-avatar">
                    <p class="judul-popup-avatar">Gunakan Avatar Bawaan</p>
                    <div class="daftar-avatar">
                        @foreach ($daftarAvatar as $avatar)
                            <img src="{{ asset('assets/'.$avatar) }}" alt="{{ pathinfo($avatar, PATHINFO_FILENAME) }}" data-avatar="{{ $avatar }}" class="pilihan-avatar">
                        @endforeach
                    </div>
                    <div class="aksi-popup-avatar">
                        <button type="button" class="tutup-popup-avatar">Batal</button>
                        <button type="button" class="simpan-popup-avatar">Simpan</button>
                    </div>
                </div>
            </div>
        </div>

        <form id="form-avatar" method="POST" action="{{ route('profil.avatar') }}" hidden>
            @csrf
            @method('PUT')
            <input type="hidden" name="avatar" id="input-avatar">
        </form>

        <div class="info-akun-terkunci">
            <p>Nama Lengkap</p>
            <input type="text" class="nama-lengkap" value="{{ $user->name }}" readonly>

            <p>Email</p>
            <input type="email" class="email-user" value="{{ $user->email }}" readonly>
        </div>

        <div class="aksi-bawah-profil">
            <a href="{{ route('dashboard') }}" class="tombol-kembali">Kembali</a>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const popup = document.querySelector('.popup-avatar');
        const pilihan = document.querySelectorAll('.pilihan-avatar');
        const inputAvatar = document.getElementById('input-avatar');

        function bersihkanPilihan() {
            pilihan.forEach(p => p.classList.remove('terpilih'));
        }

        document.querySelector('.tombol-ubah-foto').addEventListener('click', () => popup.classList.add('aktif'));

        document.querySelector('.tutup-popup-avatar').addEventListener('click', function () {
            popup.classList.remove('aktif');
            inputAvatar.value = '';
            bersihkanPilihan();
        });

        pilihan.forEach(function (gambar) {
            gambar.addEventListener('click', function () {
                bersihkanPilihan();
                gambar.classList.add('terpilih');
                inputAvatar.value = gambar.dataset.avatar;
            });
        });

        document.querySelector('.simpan-popup-avatar').addEventListener('click', function () {
            if (!inputAvatar.value) {
                alert('Pilih salah satu avatar terlebih dahulu!');
                return;
            }
            document.getElementById('form-avatar').submit();
        });
    </script>
@endpush
