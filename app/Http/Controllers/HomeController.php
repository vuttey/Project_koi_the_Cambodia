<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Get all products with their prices and cup sizes
        $products = Product::with(['prices.cupSize', 'category'])
            ->whereHas('category', function($query) {
                $query->where('category_name', 'Drink');
            })
            ->get();

        // Group products - first 3 as signature, rest as more drinks
        $signatureDrinks = $products->take(3);
        $moreDrinks = $products->slice(3);

        return view('home', compact('signatureDrinks', 'moreDrinks'));
    }
}