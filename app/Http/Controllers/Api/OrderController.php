<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20'
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Generate unique guest username
        $guestUsername = 'guest_' . Str::random(12);
        while (Order::where('guest_username', $guestUsername)->exists()) {
            $guestUsername = 'guest_' . Str::random(12);
        }

        $order = Order::create([
            'guest_username' => $guestUsername,
            'product_id' => $product->id,
            'customer_name' => $validated['customer_name'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'city' => $validated['city'],
            'postal_code' => $validated['postal_code'] ?? null,
            'total_amount' => $product->price,
            'status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully',
            'data' => [
                'guest_username' => $guestUsername,
                'order_id' => $order->id,
                'order' => $order->load('product')
            ]
        ], 201);
    }

    public function trackOrder(Request $request)
    {
        $validated = $request->validate([
            'guest_username' => 'required|string|exists:orders,guest_username'
        ]);

        $orders = Order::where('guest_username', $validated['guest_username'])
            ->with('product')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }
}
