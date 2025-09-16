<?php

namespace App\Http\Controllers;

use App\Models\PaymentDetail;
use Illuminate\Http\Request;

class PaymentDetailController extends Controller
{
    public function index()
    {
        $paymentDetails = PaymentDetail::with('payments.order')->get();
        return response()->json($paymentDetails);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'payment_method' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'date' => 'sometimes|date'
        ]);

        $paymentDetail = PaymentDetail::create($validated);
        return response()->json($paymentDetail, 201);
    }

    public function show($id)
    {
        $paymentDetail = PaymentDetail::with('payments.order')->findOrFail($id);
        return response()->json($paymentDetail);
    }

    public function update(Request $request, $id)
    {
        $paymentDetail = PaymentDetail::findOrFail($id);
        
        $validated = $request->validate([
            'payment_method' => 'sometimes|required|string|max:255',
            'price' => 'sometimes|required|numeric|min:0',
            'date' => 'sometimes|date'
        ]);

        $paymentDetail->update($validated);
        return response()->json($paymentDetail);
    }

    public function destroy($id)
    {
        $paymentDetail = PaymentDetail::findOrFail($id);
        $paymentDetail->delete();
        return response()->json(null, 204);
    }
}