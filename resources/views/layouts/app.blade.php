<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dompet Sakumu')</title>
    @stack('styles')
</head>
<body>

    {{-- Sidebar navigasi global --}}
    @include('partials.navbar')

    {{-- Isi utama halaman --}}
    <div class="main-content">
        <div class="topbar-atas">
            <label for="toggle-sidebar" class="hamburger-btn" aria-label="Buka atau tutup sidebar">
                <img src="{{ asset('assets/menu sidebar.png') }}" alt="menu">
            </label>
        </div>

        @yield('content')
    </div>

    @stack('scripts')
</body>
</html>