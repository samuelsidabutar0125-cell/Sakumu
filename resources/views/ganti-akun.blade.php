@extends('layouts.app')
@section('hide_sidebar', true)

@section('title', 'Ganti Akun - Dompet SakuKu')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/ganti akun.css') }}">
@endpush

@section('content')
    <main class="halaman-ganti-akun">
        <h1>Ganti Akun</h1>

        <div class="daftar-akun">
            @foreach ($daftarAkun as $akun)
                @php $aktif = $akun->id === auth()->id(); @endphp
                <a href="{{ $aktif ? route('dashboard') : '#' }}" class="kartu-akun {{ $aktif ? 'aktif' : '' }}"
                   @unless ($aktif) onclick="event.preventDefault(); gantiAkun({{ $akun->id }});" @endunless>
                    @if ($akun->avatar)
                        <img src="{{ asset('assets/'.$akun->avatar) }}" alt="{{ $akun->name }}" class="avatar-akun">
                    @else
                        <div class="avatar-akun" style="background-color: #ffffff;"></div>
                    @endif
                    <div class="detail-akun">
                        <p class="nama-akun">{{ $akun->name }}</p>
                        <p class="email-akun">{{ $akun->email }}</p>
                    </div>
                    <img src="{{ asset('assets/ceklis.png') }}" alt="Sedang dipakai" class="ikon-tanda-aktif {{ $aktif ? 'aktif' : '' }}">
                </a>
            @endforeach
        </div>

        <div class="aksi-ganti-akun">
            <a href="#" class="tombol-masuk-akun-lain" onclick="event.preventDefault(); gantiAkun('');">
                <img src="{{ asset('assets/user-plus.png') }}" alt="Tambah Akun" class="ikon-tambah-akun">
                <span>Masuk dengan Akun lain</span>
            </a>
            <a href="{{ route('dashboard') }}" class="tombol-kembali">kembali</a>
        </div>

        <form id="form-ganti-akun" method="POST" action="{{ route('akun.ganti') }}" hidden>
            @csrf
            <input type="hidden" name="id" id="id-akun">
        </form>
    </main>
@endsection

@push('scripts')
    <script>
        function gantiAkun(id) {
            document.getElementById('id-akun').value = id;
            document.getElementById('form-ganti-akun').submit();
        }
    </script>
@endpush
