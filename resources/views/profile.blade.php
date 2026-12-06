@extends('layouts.app')

@section('title', 'Profile')
@section('content')
    <div class="form-box">
        <h2>Profile Page</h2>

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Role</label>
                <input type="text" value="{{ ucfirst($user->role) }}" disabled>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" value="{{ old('username', $user->username) }}">
            </div>
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="text" name="email" value="{{ old('email', $user->email) }}">
            </div>
            <div class="form-group">
                <label>Address</label>
                <textarea name="address" rows="3">{{ old('address', $user->address) }}</textarea>
            </div>
            <button type="submit" class="btn btn-primary btn-block">Update Profile</button>
        </form>
    </div>
@endsection