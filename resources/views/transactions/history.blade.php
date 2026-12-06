@extends('layouts.app')

@section('title', 'Transaction History')
@section('content')
    <h2>Transaction History</h2>
    @if ($transactions->isEmpty())
        <p>No transaction is found.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Transaction ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->id }}</td>
                        <td>{{ $transaction->date->format('d M Y') }}</td>
                        <td>Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</td>
                        <td><a href="{{ route('receipt', $transaction->id) }}" class="btn btn-outline btn-sm">Detail</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $transactions->links() }}
    @endif
@endsection