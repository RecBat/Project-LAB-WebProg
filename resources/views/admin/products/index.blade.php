@extends('layouts.app')

@section('title', 'Products')
@section('content')
    <div class="flex-between">
        <h2>Manage Product</h2>
        <a href="{{ route('products.create') }}" class="btn btn-primary">Create Product</a>
    </div>

    @if ($products->isEmpty())
        <p>No product is found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name }}</td>
                        <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        <td>{{ $product->stock }}</td>
                        <td><a href="{{ route('products.edit', $product->id) }}" class="btn btn-outline btn-sm">Update</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $products->links() }}
    @endif
@endsection