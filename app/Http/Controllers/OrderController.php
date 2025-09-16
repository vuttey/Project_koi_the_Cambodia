<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['staff.position.branch', 'member.membership', 'orderDetails.product.category', 'orderDetails.topping', 'orderDetails.addon.details', 'payments.paymentDetail'])
            ->orderBy('orderdate', 'desc')
            ->get();
        
        return response()->json($orders);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'staff_id' => 'required|exists:staff,staff_id',
            'member_id' => 'required|exists:member,member_id',
            'orderdate' => 'sometimes|date'
        ]);

        $order = Order::create($validated);
        return response()->json($order->load(['staff', 'member']), 201);
    }

    public function show($id)
    {
        $order = Order::with(['staff.position.branch', 'member.membership', 'orderDetails.product.category', 'orderDetails.product.prices.cupSize', 'orderDetails.topping', 'orderDetails.addon.details', 'payments.paymentDetail'])
            ->findOrFail($id);
        
        return response()->json($order);
    }

    public function update(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        
        $validated = $request->validate([
            'staff_id' => 'sometimes|required|exists:staff,staff_id',
            'member_id' => 'sometimes|required|exists:member,member_id',
            'orderdate' => 'sometimes|date'
        ]);

        $order->update($validated);
        return response()->json($order->load(['staff', 'member']));
    }

    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return response()->json(null, 204);
    }
}