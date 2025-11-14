@extends('layouts.masterlayout')

@section('title', 'Hasil Pencarian')

@section('content')
<div class="row">
    <div class="col-12">
        <h1>Hasil Pencarian Franchise</h1>

        @if($query)
            <p>Menampilkan hasil untuk: <strong>"{{ $query }}"</strong></p>

            @if($resultsCount > 0)
                <p class="text-success">{{ $resultsCount }} franchise ditemukan</p>

                <div class="search-results mt-4">
                    @foreach($results as $franchise)
                        <div class="card mb-4">
                            <div class="row g-0">
                                {{-- Gambar --}}
                                <div class="col-md-4">
                                    <img src="{{ asset($franchise['image']) }}" class="img-fluid rounded-start h-100" alt="{{ $franchise['title'] }}" style="object-fit: cover;">
                                </div>
                                {{-- Konten --}}
                                <div class="col-md-8">
                                    <div class="card-body">
                                        <h5 class="card-title">{{ $franchise['title'] }}</h5>
                                        <p class="card-text">{{ $franchise['description'] }}</p>
                                        <div class="franchise-info">
                                            <small class="text-muted">
                                                <strong>Warna:</strong> {{ $franchise['color'] }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-warning mt-4">
                    <i class="fas fa-search me-2"></i>
                    Tidak ditemukan franchise untuk "{{ $query }}". Coba dengan kata kunci lain.
                </div>
            @endif
        @else
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Silakan masukkan kata kunci pencarian di kolom search.
            </div>
        @endif
    </div>
</div>
@endsection
