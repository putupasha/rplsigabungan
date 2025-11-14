<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- Mengambil Nama Programmer dari Navbar atau menggunakan default --}}
    <title>Putu Gunadhi Pasha_M. Alvin Al Barri- @yield('title', 'Project Laravel')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    {{-- CSS Kustom (jika diperlukan) --}}
    <style>
        /* Mengatur agar ikon sosial media tidak berwarna biru default Bootstrap */
        .social-icons a {
            color: #495057;
            margin-right: 10px;
            /* Tambahkan sedikit transisi jika ingin efek hover */
            transition: color 0.3s;
        }
        .social-icons a:hover {
            color: #343a40; /* Warna lebih gelap saat hover */
        }
    </style>
    @stack('styles')
</head>
<body>

    {{-- Navbar (Header Hitam) --}}
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container-fluid container">
            {{-- Brand Sesuai Gambar --}}
            <a class="navbar-brand" href="{{ route('home') }}">Putu Gunadhi Pasha_M. Alvin Al Barri</a>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    {{-- Menu Home --}}
                    <li class="nav-item">
                        <a class="nav-link @if(Route::is('home')) active @endif" href="{{ route('home') }}">Home</a>
                    </li>
                    {{-- Menu About --}}
                    <li class="nav-item">
                        <a class="nav-link @if(Route::is('about')) active @endif" href="{{ route('about') }}">About</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    {{-- Content Section --}}
    {{-- Semua View yang menggunakan @extends('layouts.masterlayout') akan mengisi bagian ini --}}
    <div class="container my-5">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
