@extends('layouts.app')

@section('title', 'Cart')
@section('content')

    <h1>Cart Page</h1>

    @if ($carts->isEmpty())
        <div class="empty-message">Cart is empty.</div>
    @else
        <table class="cart-table">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($carts as $cart)
                    <tr>
                        <td>{{ $cart->product->name }}</td>
                        <td>Rp {{ number_format($cart->product->price, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update', $cart->id) }}" class="cart-update-form">
                                @csrf
                                <input type="number" name="qty" value="{{ $cart->qty }}"
                                       min="1" max="{{ $cart->product->stock }}">
                                <button type="submit" class="btn">Update</button>
                            </form>
                        </td>
                        <td>Rp {{ number_format($cart->qty * $cart->product->price, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.delete', $cart->id) }}">
                                @csrf
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="cart-footer">
            <p class="cart-total">Total: Rp {{ number_format($total, 0, ',', '.') }}</p>
            <a href="{{ route('checkout') }}" class="btn">Checkout</a>
        </div>
    @endif

@endsection