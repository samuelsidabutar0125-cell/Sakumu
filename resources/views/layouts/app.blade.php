<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dompet Sakumu')</title>
    @stack('styles')
</head>
<body>

    {{-- Hanya dashboard yang punya sidebar (sama seperti frontend asli).
         Halaman lain memakai @section('hide_sidebar', true) dan dirender
         TANPA div pembungkus, agar flex/centering di CSS-nya tetap bekerja. --}}
    @if (View::hasSection('hide_sidebar'))
        @yield('content')
    @else
        @include('partials.navbar')

        <div class="main-content">
            <div class="topbar-atas">
                <label for="toggle-sidebar" class="hamburger-btn" aria-label="Buka atau tutup sidebar">
                    <img src="{{ asset('assets/menu sidebar.png') }}" alt="menu">
                </label>
            </div>

            @yield('content')
        </div>
    @endif

    @include('partials.pesan')
    @stack('scripts')
</body>
</html>
