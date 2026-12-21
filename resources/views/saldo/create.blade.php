@extends('layouts.app')
@section('hide_sidebar', true)

@section('title', 'Isi Saldo Sakumu')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/isi saldo.css') }}">
@endpush

@section('content')
    <main class="halaman-isi-saldo">
      <h1>Bulan Baru Semangat Baru</h1>
      <p class="subjudul-saldo">Yuk kontrol keuanganmu biar dompet aman sampai akhir bulan.</p>

      <form method="POST" action="{{ route('saldo.store') }}">
        @csrf

        <select id="bulan-saldo" name="bulan" required>
          @foreach ($opsiBulan as $kode => $label)
            <option value="{{ $kode }}" {{ old('bulan', $bulanIni) === $kode ? 'selected' : '' }}>
              {{ $label }}
            </option>
          @endforeach
        </select>

        <label for="nominal-saldo">Masukkan nominal uang saku bulanan dari orangmu untuk mulai mencatat.</label>

        <div class="kotak-nominal">
          <span class="awalan-rp">RP</span>
          <input type="text" id="nominal-saldo" name="nominal" value="{{ old('nominal') ? number_format((int) old('nominal'), 0, ',', '.') : '' }}" inputmode="numeric" placeholder="3.000.000" required>
        </div>

        <button type="submit" class="tombol-mulai-catat" style="font-family: inherit;">
          Mulai Catat Bulan Ini
        </button>
      </form>

      <div class="kotak-tips">
        <img src="{{ asset('assets/lampu.png') }}" alt="ikon lampu tips" class="ikon-tips">
        <p>Uang Saku bukan cuma untuk dihabiskan tapi untuk dikelola biar rencana jalan terus.</p>
      </div>
    </main>
@endsection

@push('scripts')
    <script>
      // Format pemisah ribuan otomatis (3.000.000) saat mengetik — backend SaldoRequest otomatis membersihkan titiknya
      const inputNominal = document.getElementById('nominal-saldo');
      inputNominal.addEventListener('input', function () {
        const angka = this.value.replace(/\D/g, '');
        this.value = angka ? Number(angka).toLocaleString('id-ID') : '';
      });
    </script>
@endpush