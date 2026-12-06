@extends('layouts.app')

@section('title', 'Login')
@section('content')

    <div class="form-box">
        <h2>Login</h2>
        <p class="muted">Login as admin or member.</p>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label for="login">Email or Username</label>
                <input type="text" id="login" name="login" value="{{ old('login') }}">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
            </div>

            <button type="submit" class="btn btn-primary btn-block">Login</button>
        </form>

        <p class="muted">Don't have an account? <a href="{{ route('register') }}">Register</a></p>
    </div>

@endsection