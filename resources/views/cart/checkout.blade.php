@extends('layouts.app')

@section('title', 'Checkout')
@section('content')

    <h1>Checkout Page</h1>

    <table class="cart-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($carts as $cart)
                <tr>
                    <td>{{ $cart->product->name }}</td>
                    <td>Rp {{ number_format($cart->product->price, 0, ',', '.') }}</td>
                    <td>{{ $cart->qty }}</td>
                    <td>Rp {{ number_format($cart->qty * $cart->product->price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="cart-total">Total: Rp {{ number_format($total, 0, ',', '.') }}</p>

    <form method="POST" action="{{ route('checkout.process') }}" class="checkout-form">
        @csrf

        <label for="shipping_address">Shipping Address</label>
        <textarea id="shipping_address" name="shipping_address" rows="3">{{ old('shipping_address', auth()->user()->address) }}</textarea>

        <button type="submit" class="btn">Process Checkout</button>
    </form>

@endsection