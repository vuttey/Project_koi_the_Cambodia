<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderDetail;

class AdminController extends Controller
{
    public function index()
    {
        // Total orders
        $totalOrders = Order::count();

        // Total items sold
        $totalProductsSold = OrderDetail::count();

        // Total sales
        $totalSales = OrderDetail::with('product.prices')->get()->sum(function($detail) {
            $latestPrice = $detail->product->prices->sortByDesc('created_at')->first();
            return $latestPrice ? $latestPrice->product_price : 0;
        });

        // Items sold per product
        $itemsPerProduct = OrderDetail::with('product.prices')
            ->get()
            ->groupBy('product_id')
            ->map(function($details) {
                $latestPrice = $details->first()->product->prices->sortByDesc('created_at')->first();
                return (object)[
                    'product' => $details->first()->product,
                    'quantity' => $details->count(),
                    'total' => $latestPrice ? $latestPrice->product_price * $details->count() : 0
                ];
            });

        // Recent orders
        $recentOrders = Order::with(['orderDetails.product', 'staff', 'member'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'totalProductsSold',
            'totalSales',
            'itemsPerProduct',
            'recentOrders'
        ));
    }
}
