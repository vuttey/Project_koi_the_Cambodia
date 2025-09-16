@extends('layouts.app')

@section('title', 'Koi The Cambodia')

@section('content')
    <!-- Hero Carousel -->
    <div class="container-fluid p-0 mt-5">
        <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                @for($i=0; $i<4; $i++)
                    <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i==0?'active':'' }}"></button>
                @endfor
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('images/Bubble.jpg') }}" class="d-block w-100" alt="Main Hero Banner">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/wildberry.jpg') }}" class="d-block w-100" alt="Best Selling">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/strawberry yogurt.jpg') }}" class="d-block w-100" alt="New Arrivals">
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/matcha.jpg') }}" class="d-block w-100" alt="Matcha">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>
    </div>

    <!-- Menu / Products Section -->
    <div class="container h-100 text-center mt-5">
        <h1>Explore Our Drink!</h1>
        <p>A Drink from "Koi The" — grab one of your favorites</p>

        <div class="mt-5 mb-2">
            <h2 class="fade-in-up mt-5">Our Signature Drinks</h2>
            <div class="row justify-content-center g-5 mt-4">
                @foreach($signatureDrinks as $product)
                    <div class="col-md-4 d-flex flex-column align-items-center">
                        <a href="{{ route('product.detail', $product->product_id) }}">
                            <img width="300" height="400" class="rounded-4 border shadow-lg" 
                                 src="{{ asset($product->image ?? 'images/default-drink.jpg') }}" 
                                 alt="{{ $product->product_name }}">
                        </a>
                        <div class="desc mt-3 text-center">
                            <div class="fw-bold">{{ $product->product_name }}</div>
                            <span>"{{ $product->description }}"</span>
                            <div class="mt-2">
                                <small class="text-muted">
                                    From ${{ number_format($product->prices->min('product_price'), 2) }}
                                </small>
                            </div>
                        </div>
                        <button class="btn btn-dark rounded-4 py-2 fs-6 mt-3" style="width:150px;">Order Now</button>
                    </div>
                @endforeach
            </div>
        </div>

        @if($moreDrinks->count() > 0)
            <div class="container mt-5 mb-2">
                <h2 class="fade-in-up mt-5">More Signature Drinks</h2>
                <div class="row justify-content-center g-5 mt-4">
                    @foreach($moreDrinks as $product)
                        <div class="col-md-4 d-flex flex-column align-items-center">
                            <a href="{{ route('product.detail', $product->product_id) }}">
                                <img width="300" height="400" class="rounded-4 border shadow-lg" 
                                     src="{{ asset($product->image ?? 'images/default-drink.jpg') }}" 
                                     alt="{{ $product->product_name }}">
                            </a>
                            <div class="desc mt-3 text-center">
                                <div class="fw-bold">{{ $product->product_name }}</div>
                                <span>"{{ $product->description }}"</span>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        From ${{ number_format($product->prices->min('product_price'), 2) }}
                                    </small>
                                </div>
                            </div>
                            <button class="btn btn-dark rounded-4 py-2 fs-6 mt-3" style="width:150px;">Order Now</button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <!-- Newsletter -->
    <div class="container my-5 text-center">
        <h2>Stay Updated!</h2>
        <p>Get exclusive deals and the latest news from Koi Thé.</p>
        <form class="d-flex justify-content-center">
            <input type="email" class="form-control w-50 rounded-start-pill" placeholder="Enter your email">
            <button class="btn btn-dark rounded-end-pill">Subscribe</button>
        </form>
    </div>
@endsection
