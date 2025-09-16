@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="container py-5">
    <h2 class="fw-bold mb-4">Checkout</h2>

    @if(session('cart') && count(session('cart')) > 0)
        @php
            $total = 0;
            foreach(session('cart') as $item) {
                $total += $item['price'] * $item['quantity'];
            }
        @endphp

        <!-- Cart Summary -->
        <div class="mb-4">
            <h4>Cart Summary</h4>
            <ul class="list-group mb-3">
                @foreach(session('cart') as $item)
                    <li class="list-group-item d-flex justify-content-between">
                        {{ $item['name'] }} x {{ $item['quantity'] }}
                        <span>${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                    </li>
                @endforeach
                <li class="list-group-item d-flex justify-content-between fw-bold">
                    Total
                    <span>${{ number_format($total, 2) }}</span>
                </li>
            </ul>
        </div>

        <!-- Payment Methods -->
        <form action="{{ route('payment.store') }}" method="POST">
            @csrf
            <input type="hidden" name="amount" value="{{ $total }}">

            <h4>Select Payment Method</h4>
            <div class="mb-3">
                @foreach(\App\Models\PaymentDetail::all() as $method)
                    <div class="form-check">
                        <input class="form-check-input payment-method" type="radio" name="paymentdetail_id" id="method-{{ $method->paymentdetail_id }}" value="{{ $method->paymentdetail_id }}" required>
                        <label class="form-check-label" for="method-{{ $method->paymentdetail_id }}">
                            {{ $method->payment_method }}
                            @if($method->price > 0)
                                — ${{ number_format($method->price, 2) }}
                            @endif
                        </label>
                    </div>
                @endforeach
            </div>

            <!-- KHQR Preview -->
            <div id="khqr-preview" class="mb-3" style="display:none;">
                <p>Scan this QR code to pay (sample)</p>
                <img src="{{ asset('images/sample-qr.png') }}" alt="Sample QR" width="200">
            </div>

            <!-- Mock Credit Card -->
            <div id="creditcard-form" style="display:none;">
                <div class="mb-2">
                    <input type="text" class="form-control" placeholder="Card Number">
                </div>
                <div class="mb-2 d-flex gap-2">
                    <input type="text" class="form-control" placeholder="MM/YY">
                    <input type="text" class="form-control" placeholder="CVV">
                </div>
            </div>

            <button type="submit" class="btn btn-dark mt-3">Pay ${{ number_format($total, 2) }}</button>
        </form>

    @else
        <p>Your cart is empty.</p>
    @endif
</div>
@endsection

@section('scripts')
<script>
    const khqrPreview = document.getElementById('khqr-preview');
    const creditForm = document.getElementById('creditcard-form');

    document.querySelectorAll('.payment-method').forEach(el => {
        el.addEventListener('change', function() {
            const label = this.nextElementSibling.innerText;
            if(label.includes('KHQR')) {
                khqrPreview.style.display = 'block';
                creditForm.style.display = 'none';
            } else if(label.includes('Credit Card')) {
                khqrPreview.style.display = 'none';
                creditForm.style.display = 'block';
            } else {
                khqrPreview.style.display = 'none';
                creditForm.style.display = 'none';
            }
        });
    });
</script>
@endsection
