@extends('layouts.app')

@section('title', 'Categories')
@section('content')
    <h2>Manage Category</h2>

    <div class="two-col">
        <div>
            <h3>Create Category</h3>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <input type="text" name="name" placeholder="Category name" value="{{ old('name') }}">
                </div>
                <button type="submit" class="btn btn-primary">Save</button>
            </form>
        </div>

        <div>
            <h3>Category List</h3>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Update</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $cat)
                        <tr>
                            <td>{{ $cat->id }}</td>
                            <td>{{ $cat->name }}</td>
                            <td>
                                <form action="{{ route('categories.update', $cat->id) }}" method="POST" class="inline-form inline-form-wide">
                                    @csrf
                                    <input type="text" name="name" placeholder="New category name">
                                    <button type="submit" class="btn btn-primary btn-sm">Save</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection