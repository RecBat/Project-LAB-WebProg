@extends('layouts.app')

@section('title', 'Home')
@section('content')

    <h2>Product List</h2>

    @if (request()->cookie('last_search'))
        <div class="last-search">Last search: {{ request()->cookie('last_search') }}</div>
    @endif

    <form method="GET" action="{{ route('search') }}" class="search-form">
        <input type="text" name="search" placeholder="Search products...">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    @if ($products->isEmpty())
        <p class="muted">No product found.</p>
    @else
        <div class="grid">
            @foreach ($products as $product)
                <div class="card">
                    <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                    <div class="card-body">
                        <div class="card-title">{{ $product->name }}</div>
                        <span class="muted">{{ $product->category->name }}</span>
                        <strong>Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                        <span>Stock: {{ $product->stock }}</span>

                        <div class="card-actions">
                            <a href="{{ route('products.show', $product) }}" class="btn btn-primary btn-block">Detail</a>

                            @auth
                                @if (auth()->user()->role === 'member')
                                    <form method="POST" action="{{ route('cart.add', $product) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-block">Add to Cart</button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $products->links() }}

    @endif

@endsection