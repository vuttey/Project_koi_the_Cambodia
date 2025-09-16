<?php

namespace App\Http\Controllers;

use App\Models\CupSize;
use Illuminate\Http\Request;

class CupSizeController extends Controller
{
    public function index()
    {
        $cupSizes = CupSize::with('productPrices')->get();
        return response()->json($cupSizes);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'size' => 'required|string|max:255|unique:cupsize'
        ]);

        $cupSize = CupSize::create($validated);
        return response()->json($cupSize, 201);
    }

    public function show($id)
    {
        $cupSize = CupSize::with('productPrices')->findOrFail($id);
        return response()->json($cupSize);
    }

    public function update(Request $request, $id)
    {
        $cupSize = CupSize::findOrFail($id);
        
        $validated = $request->validate([
            'size' => 'sometimes|required|string|max:255|unique:cupsize,size,' . $id . ',cupsize_id'
        ]);

        $cupSize->update($validated);
        return response()->json($cupSize);
    }

    public function destroy($id)
    {
        $cupSize = CupSize::findOrFail($id);
        $cupSize->delete();
        return response()->json(null, 204);
    }
}