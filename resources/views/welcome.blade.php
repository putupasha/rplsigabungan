@extends('layouts.masterlayout')
@section('title', 'berandaku')
@section('content')
<x-alert type='success'>
    WALlPAPER ESTETIC
</x-alert>

<!-- awal dari coursel  -->
<div id="carouselExample" class="carousel slide">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img src="{{ asset ('images/1.jpg') }}" class="d-block w-100" alt="anime skull">
        </div>
        <div class="carousel-item">
            <img src="{{ asset ('images/2.jpg') }}" style="height:947px; object-fit:cover;" class="d-block w-100" alt="windows error">
        </div>
        <div class="carousel-item">
            <img src="{{ asset ('images/11.jpg') }}" style="height:947px; object-fit:cover;" class="d-block w-100" alt="wallpaperflare">
        </div>
    </div>
    <button class="carousel-csontrol-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
    </button>
    <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
        <span class="carousel-control-next-icon" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
    </button>
</div>
<!-- akhir dari coursel  -->

<!-- script otomatis slide  -->
    <script>
        const myCarouselElement = document.querySelector('#carouselExample')

const carousel = new bootstrap.Carousel(myCarouselElement, {
  interval: 5000,
  ride: 'carousel',
  touch: true,
  wrap: true
})
    </script>
<!-- akhir dari script otomatis  -->


<!-- awal dari card -->
<div class="row" style="margin: 20px;">
  <div class="col-md-4">
    <div class="card">
      <img src="{{ asset('images/1.jpg') }}" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">WALlPAPER 1</h5>
        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
        <a href="#" class="btn btn-primary">Go somewhere</a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card">
      <img src="{{ asset('images/2.jpg') }}" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">WALlPAPER 2</h5>
        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
        <a href="#" class="btn btn-primary">Go somewhere</a>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card">
      <img src="{{ asset('images/11.jpg') }}" class="card-img-top" alt="...">
      <div class="card-body">
        <h5 class="card-title">WALlPAPER 3</h5>
        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
        <a href="#" class="btn btn-primary">Go somewhere</a>
      </div>
    </div>
  </div>
</div>
<!-- akhir dari card  -->
@endsection
