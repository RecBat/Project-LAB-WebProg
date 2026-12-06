@extends('layouts.app')

@section('title', 'Transaction Receipt')
@section('content')
    <h2>Transaction Receipt</h2>

    <div class="receipt-info">
        <p>Transaction ID: {{ $transaction->id }}</p>
        <p>Date: {{ $transaction->date->format('d M Y') }}</p>
        <p>Total: Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</p>
        <p>Shipping Address: {{ $transaction->shipping_address }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaction->transactionDetails as $detail)
                <tr>
                    <td>{{ $detail->product->name }}</td>
                    <td>Rp {{ number_format($detail->price, 0, ',', '.') }}</td>
                    <td>{{ $detail->qty }}</td>
                    <td>Rp {{ number_format($detail->qty * $detail->price, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <a href="{{ route('history') }}" class="btn btn-primary">View History</a>
    <a href="{{ route('home') }}" class="btn btn-secondary">Back to Home</a>

@endsection