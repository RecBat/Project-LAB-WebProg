@extends('layouts.app')

@section('title', 'Create Product')
@section('content')
    <h2>Create Product</h2>

    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="form-box form-wide form-full">
        @csrf
        <div class="form-group">
            <label>Product Name</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>
        <div class="form-group">
            <label>Description</label>
            <textarea name="description" rows="3">{{ old('description') }}</textarea>
        </div>
        <div class="form-group">
            <label>Price</label>
            <input type="number" name="price" value="{{ old('price') }}">
        </div>
        <div class="form-group">
            <label>Stock</label>
            <input type="number" name="stock" value="{{ old('stock') }}">
        </div>
        <div class="form-group">
            <label>Category</label>
            <select name="category_id">
                <option value="">Select Category</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : ''}}>
                        {{ $cat->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Image</label>
            <input type="file" name="image">
        </div>
        <button type="submit" class="btn btn-primary">Save Product</button>
    </form>
@endsection