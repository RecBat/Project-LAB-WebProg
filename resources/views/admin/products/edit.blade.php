@extends('layouts.app')

@section('title', 'Edit '.$product->name)
@section('content')
    <h2>Update Product</h2>

    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" class="form-box form-wide form-full">
        @csrf
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" value="{{ old('name', $product->name) }}">
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input type="number" name="price" value="{{ old('price', $product->price) }}">
        </div>
        <div class="form-group">
            <label>Stock</label>
            <input type="number" name="stock" value="{{ old('stock', $product->stock) }}">
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category_id">
                <option value="">Select Category</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : ''}}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Image</label>
            <div class="image-edit">
                <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                <div class="image-edit-input">
                    <span class="muted">Leave empty to keep the current image</span>
                    <input type="file" name="image">
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Update Product</button>
        <a href="{{ route('products.manage') }}" class="btn btn-secondary">Cancel</a>
    </form>
@endsection