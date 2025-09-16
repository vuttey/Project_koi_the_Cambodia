<?php

namespace App\Http\Controllers;

use App\Models\OrderDetail;
use Illuminate\Http\Request;

class OrderDetailController extends Controller
{
    public function index()
    {
        $orderDetails = OrderDetail::with(['order.staff', 'order.member', 'product.category', 'topping', 'addon.details'])
            ->get();
        
        return response()->json($orderDetails);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'order_id' => 'required|exists:order,order_id',
            'product_id' => 'required|exists:product,product_id',
            'topping_id' => 'required|exists:topping,topping_id',
            'addon_id' => 'required|exists:addon,addon_id'
        ]);

        $orderDetail = OrderDetail::create($validated);
        return response()->json($orderDetail->load(['order', 'product', 'topping', 'addon']), 201);
    }

    public function show($id)
    {
        $orderDetail = OrderDetail::with(['order.staff', 'order.member', 'product.category', 'product.prices.cupSize', 'topping', 'addon.details'])
            ->findOrFail($id);
        
        return response()->json($orderDetail);
    }

    public function update(Request $request, $id)
    {
        $orderDetail = OrderDetail::findOrFail($id);
        
        $validated = $request->validate([
            'order_id' => 'sometimes|required|exists:order,order_id',
            'product_id' => 'sometimes|required|exists:product,product_id',
            'topping_id' => 'sometimes|required|exists:topping,topping_id',
            'addon_id' => 'sometimes|required|exists:addon,addon_id'
        ]);

        $orderDetail->update($validated);
        return response()->json($orderDetail->load(['order', 'product', 'topping', 'addon']));
    }

    public function destroy($id)
    {
        $orderDetail = OrderDetail::findOrFail($id);
        $orderDetail->delete();
        return response()->json(null, 204);
    }
}