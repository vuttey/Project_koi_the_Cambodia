<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['category', 'prices.cupSize'])->get();
        return response()->json($products);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'category_id' => 'required|exists:category,category_id',
            'description' => 'nullable|string',
            'image' => 'nullable|string'
        ]);

        $product = Product::create($validated);
        return response()->json($product->load(['category', 'prices']), 201);
    }

    public function show($id)
    {
        $product = Product::with(['category', 'prices.cupSize', 'orderDetails'])->findOrFail($id);
        return response()->json($product);
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'product_name' => 'sometimes|required|string|max:255',
            'category_id' => 'sometimes|required|exists:category,category_id',
            'description' => 'nullable|string',
            'image' => 'nullable|string'
        ]);

        $product->update($validated);
        return response()->json($product->load(['category', 'prices']));
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return response()->json(null, 204);
    }
    public function showPage($id)
    {
        $product = Product::with(['category', 'prices.cupSize'])->findOrFail($id);
        return view('product-detail', compact('product'));
    }
}