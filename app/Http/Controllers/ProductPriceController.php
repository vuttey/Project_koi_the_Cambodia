<?php

namespace App\Http\Controllers;

use App\Models\ProductPrice;
use Illuminate\Http\Request;

class ProductPriceController extends Controller
{
    public function index()
    {
        $prices = ProductPrice::with(['product.category', 'cupSize'])->get();
        return response()->json($prices);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:product,product_id',
            'cupsize_id' => 'required|exists:cupsize,cupsize_id',
            'product_price' => 'required|numeric|min:0'
        ]);

        // Check if price already exists for this product and cup size
        $existing = ProductPrice::where('product_id', $validated['product_id'])
            ->where('cupsize_id', $validated['cupsize_id'])
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Price already exists for this product and cup size'], 422);
        }

        $price = ProductPrice::create($validated);
        return response()->json($price->load(['product.category', 'cupSize']), 201);
    }

    public function show($id)
    {
        $price = ProductPrice::with(['product.category', 'cupSize'])->findOrFail($id);
        return response()->json($price);
    }

    public function update(Request $request, $id)
    {
        $price = ProductPrice::findOrFail($id);
        
        $validated = $request->validate([
            'product_id' => 'sometimes|required|exists:product,product_id',
            'cupsize_id' => 'sometimes|required|exists:cupsize,cupsize_id',
            'product_price' => 'sometimes|required|numeric|min:0'
        ]);

        $price->update($validated);
        return response()->json($price->load(['product.category', 'cupSize']));
    }

    public function destroy($id)
    {
        $price = ProductPrice::findOrFail($id);
        $price->delete();
        return response()->json(null, 204);
    }
}