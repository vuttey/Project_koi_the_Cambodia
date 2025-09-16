@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Admin Dashboard</h1>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Total Orders</h5>
                <h2>{{ $totalOrders }}</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card p-3">
                <h5>Total Items Sold</h5>
                <h2>{{ $totalProductsSold }}</h2>
            </div>
        </div>
    </div>

    <h3>Items Sold per Product</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Product</th>
                <th>Quantity Sold</th>
                <th>Total Sales</th>
            </tr>
        </thead>
        <tbody>
            @foreach($itemsPerProduct as $item)
                <tr>
                    <td>{{ $item->product->product_name ?? 'Unknown' }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>${{ number_format($item->total, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>


    <h3>Recent Orders</h3>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>Order ID</th>
                <th>Items</th>
                <th>Staff</th>
                <th>Member</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($recentOrders as $order)
                <tr>
                    <td>{{ $order->order_id }}</td>
                    <td>
                        @foreach($order->orderDetails as $detail)
                            {{ $detail->product->product_name ?? 'Unknown' }}<br>
                        @endforeach
                    </td>
                    <td>{{ $order->staff->first_name ?? '' }}</td>
                    <td>{{ $order->member->first_name ?? '' }}</td>
                    <td>{{ $order->created_at }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
