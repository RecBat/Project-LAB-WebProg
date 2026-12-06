@extends('layouts.app')

@section('title', 'Search')
@section('content')

    <h2>Search Product</h2>

    <form method="GET" action="{{ route('search') }}" class="search-form">
        <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    @if ($products !== null)
        <p class="muted">Results for: <strong>{{ request('search') }}</strong></p>

        @if ($products->isEmpty())
            <div class="alert alert-error">No products found.</div>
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
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{ $products->links() }}

        @endif
    @endif

@endsection