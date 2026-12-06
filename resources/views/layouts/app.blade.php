<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TokAPedia') | TokAPedia</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

<nav class="navbar">
    <a class="brand" href="{{ route('home') }}">TokAPedia</a>

    <ul class="nav-links">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('search') }}">Search</a></li>

        @guest
            <li><a href="{{ route('login') }}">Login</a></li>
            <li><a href="{{ route('register') }}">Register</a></li>
        @endguest

        @auth
            @if (auth()->user()->role === 'member')
                <li><a href="{{ route('cart.index') }}">Cart</a></li>
                <li><a href="{{ route('transactions.history') }}">History</a></li>
            @endif

            @if (auth()->user()->role === 'admin')
                <li><a href="{{ route('admin.products.index') }}">Manage Product</a></li>
                <li><a href="{{ route('admin.categories.index') }}">Manage Category</a></li>
            @endif

            <li><a href="{{ route('profile') }}">{{ auth()->user()->username }}</a></li>
            <li>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="link-btn">Logout</button>
                </form>
            </li>
        @endauth
    </ul>
</nav>

<main class="container">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @yield('content')
</main>

<footer class="footer">
    <p>&copy; {{ date('Y') }} TokAPedia - AP Group. All rights reserved.</p>
</footer>

</body>
</html>