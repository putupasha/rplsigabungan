@extends('layouts.masterlayout')

@section('title', 'Home')

@section('content')

    {{-- Header Sesuai Gambar --}}
    <h2 class="text-center mb-5">Selamat Datang di Website Kami</h2>

    {{-- Container untuk 6 Kotak (Grid 3x2) --}}
    <div class="row g-4">

        @forelse ($franchise_data as $data)
            {{-- 3 kolom per baris di desktop --}}
            <div class="col-md-4">

                {{-- Kartu Franchise --}}
                <div class="card h-100 border-0 shadow-sm overflow-hidden">
                    <div class="row g-0">

                        {{-- Kolom Kiri: Foto --}}
                        <div class="col-6">
                            <img src="{{ asset($data['image'] ?? 'images/placeholder.jpg') }}"
                                 class="img-fluid"
                                 alt="{{ $data['title'] }}"
                                 style="object-fit: cover; height: 100%; min-height: 200px; width: 100%;">
                        </div>

                        {{-- Kolom Kanan: Deskripsi --}}
                        <div class="col-6 p-3 {{ $data['color'] ?? 'bg-light' }}">
                            <h5 class="card-title fw-bold">{{ $data['title'] }}</h5>

                            <p class="small text-muted mb-3">
                                {{ \Illuminate\Support\Str::limit($data['description'], 100, '...') }}
                            </p>

                            {{-- Ikon Sosial Media - Font Awesome 6 --}}
                            <div class="social-icons">
                                <a href="#" class="text-decoration-none text-dark me-2">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="text-decoration-none text-dark me-2">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="text-decoration-none text-dark me-2">
                                    <i class="fab fa-youtube"></i>
                                </a>
                                <a href="#" class="text-decoration-none text-dark">
                                <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    Tidak ada data franchise yang ditemukan.
                </div>
            </div>
        @endforelse

    </div>

    {{-- Total Franchise --}}
    <div class="text-center mt-5">
        <p class="text-muted">
            Total Franchise: <strong>{{ $total_franchise ?? 0 }}</strong>
        </p>
    </div>

@endsection
