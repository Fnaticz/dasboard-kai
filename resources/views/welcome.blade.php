<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/css/homepage.css', 'resources/js/app.js'])
        @endif
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18]">
    <header class="sticky top-0 z-50 shadow-md">
        <nav class="navbar">
            <div class="brand">
                <img src="/logo-kai.png" alt="KAI" height="40">
                <h2>Pantauan Kinerja Depo Kereta Ketapang</h2>
            </div>
            <ul class="nav-links">
                <li><a href="/">Beranda</a></li>
                @if (Route::has('dashboard'))
                    <li><a href="{{ route('dashboard') }}">Dashboard</a></li>
                @endif
                @if (Route::has('login'))
                    @auth
                        <li><a href="{{ url('/dashboard') }}">Akun</a></li>
                    @else
                        <li><a href="{{ route('login') }}">Masuk</a></li>
                        @if (Route::has('register'))
                            <li><a href="{{ route('register') }}">Daftar</a></li>
                        @endif
                    @endauth
                @endif
            </ul>
            <div class="menu-toggle">&#9776;</div>
        </nav>
    </header>
        <div class="container">
            <div class="card">
                <h3>Jumlah Kereta</h3>
                <div class="big">108</div>
            </div>
            <div class="card">
                <h3>Jumlah Gerbong</h3>
                <div class="big">12</div>
            </div>
            <div class="card">
                <h3>Progres Perawatan</h3>
                <div class="progress-circle">80%</div>
            </div>
            <div class="card">
                <h3>Saldo Gudang</h3>
                <div class="big">Rp862.922.621</div>
            </div>

            <div class="card" style="grid-column: span 2;">
                <h3>Program Perawatan Hari Ini</h3>
                <table>
                    <thead>
                        <tr><th>Nomor Kereta</th><th>Program</th></tr>
                    </thead>
                    <tbody>
                        <tr><td>K3N 01234</td><td>P12</td></tr>
                        <tr><td>K30 01 234</td><td>P12</td></tr>
                        <tr><td>K30 09 15</td><td>P15</td></tr>
                    </tbody>
                </table>
            </div>

            <div class="card">
                <h3>Realisasi Perawatan</h3>
                <div class="progress-circle">80%</div>
            </div>

            <div class="card">
                <h3>Grafik Program & Realisasi</h3>
                <div class="chart-placeholder">[Chart Placeholder]</div>
            </div>
        </div>

        @if (Route::has('login'))
            <div class="h-14.5 hidden lg:block"></div>
        @endif

        <script>
            document.querySelector('.menu-toggle').addEventListener('click', function() {
                document.querySelector('.nav-links').classList.toggle('show');
            });
        </script>
    </body>
</html>
