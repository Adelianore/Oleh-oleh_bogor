@extends('layouts.app')

@section('content')
<h2>{{ $shop->name }}</h2>

<p><strong>Alamat:</strong> {{ $shop->address }}</p>
<p><strong>Jam Operasional:</strong> {{ $shop->open_time }} - {{ $shop->close_time }}</p>

<h3>Daftar Makanan</h3>
<ul>
@foreach($shop->foods as $food)
    <li>
        {{ $food->name }}
        @if($food->is_best_seller)
            ⭐ Terlaris
        @endif
    </li>
@endforeach
</ul>

<a href="{{ route('shops.index') }}">← Kembali</a>
@endsection
