@extends('layouts.app')

@section('title', 'Koi The Cambodia - Categories')

@section('content')

<div class="container mt-5">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 border-end">
            <h4 class="mb-4">Drink Categories</h4>
            <ul class="list-group">
                <!-- All Drinks link -->
                <li class="list-group-item {{ !isset($id) ? 'active' : '' }}">
                    <a href="{{ route('category.index') }}" class="text-decoration-none {{ !isset($id) ? 'text-white fw-bold' : 'text-dark' }}">
                        All Drinks
                    </a>
                </li>

                <!-- Loop through categories -->
                @foreach($categories as $category)
                    <li class="list-group-item {{ isset($id) && $id == $category->category_id ? 'active' : '' }}">
                        <a href="{{ route('category.index', $category->category_id) }}" 
                           class="text-decoration-none {{ isset($id) && $id == $category->category_id ? 'text-white fw-bold' : 'text-dark' }}">
                            {{ $category->category_name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Products -->
        <div class="col-md-9">
            <h2>{{ isset($id) ? $categories->find($id)->category_name : 'All Drinks' }}</h2>
            <div class="row g-4 mt-3">
                @foreach($products as $product)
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
                        <button class="btn btn-dark rounded-4 py-2 fs-6 mt-3" style="width: 150px;">Order Now</button>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@endsection
