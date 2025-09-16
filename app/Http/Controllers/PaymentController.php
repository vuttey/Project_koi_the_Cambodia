<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Models\OrderDetail;
use App\Models\Order;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['order.staff', 'order.member', 'paymentDetail'])
            ->orderBy('payment_date', 'desc')
            ->get();
        
        return response()->json($payments);
    }

    public function store(Request $request)
    {
        $orderId = $request->input('order_id');
        $amount = $request->input('amount');
        $paymentDetailId = $request->input('paymentdetail_id');

        // Create a Payment record (mock)
        $payment = Payment::create([
            'order_id' => $orderId,
            'paymentdetail_id' => $paymentDetailId,
            'amount' => $amount,
            'status' => 'Paid',
        ]);

        // Clear the cart
        session()->forget('cart');

        // Redirect to success page
        return redirect()->route('checkout.success', $payment->id);
    }



    public function show($id)
    {
        $payment = Payment::with(['order.staff', 'order.member', 'order.orderDetails', 'paymentDetail'])
            ->findOrFail($id);
        
        return response()->json($payment);
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);
        
        $validated = $request->validate([
            'amount' => 'sometimes|required|numeric|min:0',
            'payment_date' => 'sometimes|date',
            'order_id' => 'sometimes|required|exists:orders,order_id',  // <- fixed
            'paymentdetail_id' => 'sometimes|required|exists:paymentdetail,paymentdetail_id'
        ]);

        $payment->update($validated);
        return response()->json($payment->load(['order', 'paymentDetail']));
    }

    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();
        return response()->json(null, 204);
    }
    public function success($id)
    {
        // Fetch order and payment
        $order = \App\Models\Order::with('orderDetails.product')->findOrFail($id);
        $payment = \App\Models\Payment::where('order_id', $id)->firstOrFail();

        return view('checkout-success', compact('order', 'payment'));
    }
}