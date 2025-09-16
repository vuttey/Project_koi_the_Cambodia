<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Addon;

class CartController extends Controller
{
    // Add product to cart
    public function add(Request $request, $id)
    {
        $product = Product::with('category', 'prices.cupSize')->findOrFail($id);

        $selectedSize = $request->input('size');
        $quantity = (int) $request->input('quantity', 1);
        $addons = $request->input('addons', []);

        // Ensure $addons is always an array
        if (is_string($addons)) {
            $addons = $addons !== '' ? explode(',', $addons) : [];
        } elseif (!is_array($addons)) {
            $addons = [];
        }

        // Determine price for selected size
        $priceObj = $product->prices->firstWhere('cupSize.size', $selectedSize);
        $price = $priceObj ? $priceObj->product_price : 0;

        $cart = session()->get('cart', []);

        // Unique key for product + size + addons
        $cartKey = $id . '_' . md5($selectedSize . implode(',', $addons));

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'product_id' => $product->product_id,
                'name'       => $product->product_name,
                'image'      => $product->image,
                'category'   => $product->category->category_name ?? 'N/A',
                'price'      => $price,
                'quantity'   => $quantity,
                'size'       => $selectedSize,
                'ice'        => $request->input('ice'),
                'sugar'      => $request->input('sugar'),
                'addons'     => $addons,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->back()->with('success', 'Product added to cart successfully!');
    }

    // Show cart page
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += ($item['price'] ?? 0) * ($item['quantity'] ?? 1);
        }

        return view('cart.index', compact('cart', 'total'));
    }

    // Update quantity
    // Update quantity
    public function update(Request $request, $cartKey)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$cartKey])) {
            // Get quantity from request, ensure at least 1
            $quantity = max(1, (int) $request->input('quantity', 1));
            $cart[$cartKey]['quantity'] = $quantity;

            session()->put('cart', $cart);

            return redirect()->route('cart.index')->with('success', 'Cart updated!');
        }

        return redirect()->route('cart.index')->with('error', 'Product not found in cart.');
    }

    // Remove product from cart
    public function remove($cartKey)
    {
        $cart = session()->get('cart', []);

        if(isset($cart[$cartKey])) {
            unset($cart[$cartKey]);
            session()->put('cart', $cart);
            return redirect()->route('cart.index')->with('success', 'Product removed!');
        }

        return redirect()->route('cart.index')->with('error', 'Product not found in cart.');
    }
public function checkout()
{
    $cart = session()->get('cart', []);
    if (empty($cart)) {
        return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
    }

    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Just pass cart and total to view
    return view('checkout', compact('cart', 'total'));
}

public function store(Request $request)
{
    $request->validate([
        'paymentdetail_id' => 'required|exists:payment_details,paymentdetail_id',
    ]);

    $cart = session()->get('cart', []);
    if (empty($cart)) {
        return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
    }

    $total = 0;
    foreach ($cart as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    // Assign a staff (default to staff_id = 1)
    $staff = \App\Models\Staff::find(1);

    // Create the order
    $order = \App\Models\Order::create([
        'orderdate' => now(),
        'staff_id' => $staff->staff_id,
        'member_id' => null,
    ]);

    // Save order details
    foreach ($cart as $item) {
        \App\Models\OrderDetail::create([
            'order_id' => $order->order_id,
            'product_id' => $item['product_id'],
            'quantity' => $item['quantity'],
            'price' => $item['price'],
            'size' => $item['size'],
            'ice' => $item['ice'],
            'sugar' => $item['sugar'],
            'addons' => $item['addons'] ? implode(',', $item['addons']) : null,
        ]);
    }

    // Save payment
    \App\Models\Payment::create([
        'order_id' => $order->order_id,
        'paymentdetail_id' => $request->paymentdetail_id,
        'amount' => $total,
        'payment_date' => now(),
    ]);

    // Clear cart
    session()->forget('cart');

    // Redirect to success page
    return redirect()->route('checkout.success', ['id' => $order->order_id]);
}

}