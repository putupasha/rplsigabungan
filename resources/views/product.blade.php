@extends('layouts.masterlayout')
@section('title', 'hal produk')
@section('content')
<h3>
    {{ $product['id']}}<br>
    {{ $product['barang']}}<br>
    Rp {{ $product['harga']}}<br>
</h3>

@endsection
