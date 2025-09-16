@extends('layouts.app')

@section('title', 'Payment Successful')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Payment Successful!</h2>

    <p>Thank you for your order. Your payment of ${{ number_format($payment->amount, 2) }} has been received.</p>

    <h4>Order Summary</h4>
    <ul class="list-group mb-3">
        @foreach($order->orderDetails as $item)
            <li class="list-group-item d-flex justify-content-between">
                {{ $item->product->product_name }} x {{ $item->quantity }}
                <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
            </li>
        @endforeach
    </ul>

    <p class="fw-bold">Total: ${{ number_format($payment->amount, 2) }}</p>

    <a href="{{ route('home') }}" class="btn btn-dark mt-3">Back to Home</a>
</div>
@endsection
