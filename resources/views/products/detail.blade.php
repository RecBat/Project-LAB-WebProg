@extends('layouts.app')

@section('title', $product->name)
@section('content')

    <div class="detail">
        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">

        <div class="detail-info">
            <h2>{{ $product->name }}</h2>
            <p class="muted">Category: {{ $product->category->name }}</p>
            <p><strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong></p>
            <p>Available stock: {{ $product->stock }}</p>
            <p>{{ $product->description }}</p>

            @guest
                <a href="{{ route('login') }}" class="btn btn-primary">Login to Buy</a>
            @endguest

            @auth
                @if (auth()->user()->role === 'member')
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="inline-form">
                        @csrf
                        <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}">
                        <button type="submit" class="btn btn-primary">Add to Cart</button>
                    </form>
                @endif
            @endauth
        </div>
    </div>

@endsection