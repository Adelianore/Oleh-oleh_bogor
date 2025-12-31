@extends('layouts.app')

@section('content')
<h2>Daftar Toko Oleh-Oleh Bogor</h2>

@foreach($shops as $shop)
<div class="card">
    <h3>{{ $shop->name }}</h3>
    <p>Alamat: {{ $shop->address }}</p>
    <p>Jam Buka: {{ $shop->open_time }} - {{ $shop->close_time }}</p>

    <strong>Oleh-oleh Terlaris:</strong>
    <ul>
        @foreach($shop->foods->where('is_best_seller', true) as $food)
            <li>{{ $food->name }}</li>
        @endforeach
    </ul>

    <a href="{{ route('shops.show', $shop->id) }}">Lihat Toko</a>
</div>
@endforeach
@endsection
