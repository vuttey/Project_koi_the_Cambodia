<?php

namespace App\Http\Controllers;

use App\Models\Topping;
use Illuminate\Http\Request;

class ToppingController extends Controller
{
    public function index()
    {
        $toppings = Topping::with('orderDetails')->get();
        return response()->json($toppings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'topping_name' => 'required|string|max:255|unique:topping',
            'topping_price' => 'required|numeric|min:0'
        ]);

        $topping = Topping::create($validated);
        return response()->json($topping, 201);
    }

    public function show($id)
    {
        $topping = Topping::with('orderDetails')->findOrFail($id);
        return response()->json($topping);
    }

    public function update(Request $request, $id)
    {
        $topping = Topping::findOrFail($id);
        
        $validated = $request->validate([
            'topping_name' => 'sometimes|required|string|max:255|unique:topping,topping_name,' . $id . ',topping_id',
            'topping_price' => 'sometimes|required|numeric|min:0'
        ]);

        $topping->update($validated);
        return response()->json($topping);
    }

    public function destroy($id)
    {
        $topping = Topping::findOrFail($id);
        $topping->delete();
        return response()->json(null, 204);
    }
}