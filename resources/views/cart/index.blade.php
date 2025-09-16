{{-- resources/views/cart.blade.php --}}
@extends('layouts.app')

@section('title', 'Your Cart')

@section('content')
<link href="{{ asset('css/product-detail.css') }}" rel="stylesheet">

<div class="container py-5">
    <h2 class="fw-bold mb-4">Your Cart</h2>

    @if(session('cart') && count(session('cart')) > 0)
        @php $total = 0; @endphp

        @foreach(session('cart') as $key => $item)
        @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
        <div class="row mb-4 border p-3 rounded-4 shadow-sm align-items-center">
            <!-- Product Image -->
            <div class="col-md-4 text-center">
                <img src="{{ asset($item['image'] ?? 'images/default-drink.jpg') }}" 
                     alt="{{ $item['name'] }}" 
                     class="rounded-4 border shadow-lg" 
                     style="width: 200px; height: 300px; object-fit: cover;">
            </div>

            <!-- Product Details -->
            <div class="col-md-8">
                <h4 class="fw-bold">{{ $item['name'] }}</h4>
                <p class="text-secondary fst-italic mb-1">Category: {{ $item['category'] ?? 'N/A' }}</p>
                <p class="mb-1">Size: {{ $item['size'] }}</p>
                <p class="mb-1">Ice: {{ $item['ice'] }}</p>
                <p class="mb-1">Sugar: {{ $item['sugar'] }}</p>
                <p class="mb-1">Add-ons: {{ $item['addons'] ? implode(', ', (array)$item['addons']) : 'None' }}</p>

                <!-- Quantity Controls -->
                <form id="form-{{ $key }}" action="{{ route('cart.update', $key) }}" method="POST" class="d-flex align-items-center gap-2 mt-2 mb-2">
                    @csrf
                    @method('PATCH')
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="changeQty('{{ $key }}', -1)">-</button>
                    <input type="hidden" name="quantity" id="quantity-{{ $key }}" value="{{ $item['quantity'] }}">
                    <span class="fs-5 fw-bold" id="qty-display-{{ $key }}">{{ $item['quantity'] }}</span>
                    <button type="button" class="btn btn-outline-secondary btn-sm" onclick="changeQty('{{ $key }}', 1)">+</button>
                </form>

                <!-- Subtotal -->
                <p class="fs-5 fw-bold">Subtotal: ${{ number_format($subtotal, 2) }}</p>

                <!-- Remove Button -->
                <form action="{{ route('cart.remove', $key) }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm">Remove</button>
                </form>
            </div>
        </div>
        @endforeach
        @if(session('cart') && count(session('cart')) > 0)
        <div class="text-end mt-4">
            <h4>Total: ${{ number_format($total, 2) }}</h4>
            <a href="{{ route('cart.checkout') }}" class="btn btn-dark rounded-4 py-2 px-4 fs-6 mt-3">
                Proceed to Checkout
            </a>
        </div>
        @endif

    @else
        <p>Your cart is empty.</p>
    @endif
</div>
@endsection

@section('scripts')
<script>
function changeQty(key, delta) {
    const input = document.getElementById('quantity-' + key);
    const display = document.getElementById('qty-display-' + key);
    let value = parseInt(input.value);
    value += delta;
    if(value < 1) value = 1; // prevent negative quantity
    input.value = value;
    display.innerText = value;

    // auto-submit the form whenever quantity changes
    document.getElementById('form-' + key).submit();
}
</script>
@endsection
