<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TokAPedia') | TokAPedia</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
                @if (Auth::user()->role === 'member')
                    <li><a href="{{ route('cart') }}">Cart</a></li>
                    <li><a href="{{ route('history') }}">History</a></li>
                @endif

                @if (Auth::user()->role === 'admin')
                    <li><a href="{{ route('products.manage') }}">Manage Product</a></li>
                    <li><a href="{{ route('categories') }}">Manage Category</a></li>
                @endif

                <li><a href="{{ route('profile') }}">{{ Auth::user()->username }}</a></li>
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
        @include('partials.alerts')

        @yield('content')
    </main>

    <footer class="footer">
        <p>TokAPedia - 2026. All rights reserved.</p>
    </footer>
</body>
</html>