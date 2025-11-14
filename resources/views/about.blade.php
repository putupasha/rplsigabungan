@extends('layouts.masterlayout')

@section('title', 'About Us')

@section('content')
    <h2 class="text-center mb-5">About Us</h2>

    {{-- Programmer 1 - Foto Kiri, Deskripsi Kanan --}}
    <div class="card mb-5 shadow-lg border-0">
        <div class="row g-0">
            {{-- Bagian Kiri (Foto Programmer 1) --}}
            <div class="col-md-6">
                <img src="{{ asset($data_programmer['Programmer 1']['image'] ?? 'images/default.jpg') }}"
                     class="img-fluid rounded-start"
                     alt="{{ $data_programmer['Programmer 1']['role'] ?? 'Programmer' }}"
                     style="object-fit: cover; height: 100%; min-height: 350px; width: 100%;">
            </div>

            {{-- Bagian Kanan (Info Programmer 1) --}}
            <div class="col-md-6 {{ $data_programmer['Programmer 1']['background_color'] ?? 'bg-light' }} p-4 d-flex flex-column justify-content-center">
                <h3 class="card-title">{{ $data_programmer['Programmer 1']['nama'] ?? 'Nama Programmer 1' }}</h3>
                <p class="text-muted fw-bold">NIM: {{ $data_programmer['Programmer 1']['nim'] ?? 'NIM Programmer 1' }}</p>
                <p class="lead">{{ $data_programmer['Programmer 1']['role'] ?? 'Role Programmer' }}</p>
                <hr>
                {{-- Ikon Sosial Media --}}
                <div class="social-icons mt-2">
                    <a href="#" class="text-decoration-none text-dark me-3"><i class="fab fa-facebook-f fa-lg"></i></a>
                    <a href="#" class="text-decoration-none text-dark me-3"><i class="fab fa-twitter fa-lg"></i></a>
                    <a href="#" class="text-decoration-none text-dark me-3"><i class="fab fa-youtube fa-lg"></i></a>
                    <a href="#" class="text-decoration-none text-dark"><i class="fab fa-instagram fa-lg"></i></a>
                </div>
            </div>
        </div>
    </div>

    {{-- Programmer 2 - Deskripsi Kiri, Foto Kanan --}}
    <div class="card mb-4 shadow-lg border-0">
        <div class="row g-0 flex-md-row-reverse">
            {{-- Bagian Kanan (Foto Programmer 2) --}}
            <div class="col-md-6">
                <img src="{{ asset($data_programmer['Programmer 2']['image'] ?? 'images/default.jpg') }}"
                     class="img-fluid rounded-start"
                     alt="{{ $data_programmer['Programmer 2']['role'] ?? 'Programmer' }}"
                     style="object-fit: cover; height: 100%; min-height: 350px; width: 100%;">
            </div>

            {{-- Bagian Kiri (Info Programmer 2) --}}
            <div class="col-md-6 {{ $data_programmer['Programmer 2']['background_color'] ?? 'bg-light' }} p-4 d-flex flex-column justify-content-center">
                <h3 class="card-title">{{ $data_programmer['Programmer 2']['nama'] ?? 'Nama Programmer 2' }}</h3>
                <p class="text-muted fw-bold">NIM: {{ $data_programmer['Programmer 2']['nim'] ?? 'NIM Programmer 2' }}</p>
                <p class="lead">{{ $data_programmer['Programmer 2']['role'] ?? 'Role Programmer' }}</p>
                <hr>
                {{-- Ikon Sosial Media --}}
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

    {{-- Tombol Back to Home --}}
    <div class="text-center mt-5">
        <a href="{{ route('home') }}" class="btn btn-primary">
            <i class="fas fa-arrow-left me-2"></i> Back to Home
        </a>
    </div>
@endsection
