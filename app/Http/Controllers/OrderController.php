<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Order::with('items.product.category');

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $q = $request->search;
            $query->where(function ($query) use ($q) {
                $query->where('customer_name', 'like', "%{$q}%")
                    ->orWhere('customer_phone', 'like', "%{$q}%")
                    ->orWhere('customer_email', 'like', "%{$q}%");
            });
        }

        $orders = $query->latest()->paginate(10);

        return response()->json($orders);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_email' => 'nullable|email|max:255',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        $total = 0;
        $orderItems = [];

        foreach ($data['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);

            $orderItems[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_type' => $product->type,
                'product_duration' => $product->duration,
                'price' => $product->price,
                'quantity' => $item['quantity'],
            ];

            $total += $product->price * $item['quantity'];
        }

        $order = Order::create([
            'customer_name' => $data['customer_name'],
            'customer_phone' => $data['customer_phone'],
            'customer_email' => $data['customer_email'] ?? null,
            'notes' => $data['notes'] ?? null,
            'total' => $total,
            'status' => 'pending',
        ]);

        $order->items()->createMany($orderItems);

        $order->load('items.product.category');

        return response()->json([
            'message' => 'Pesanan berhasil dibuat',
            'data' => $order,
        ], 201);
    }

    public function show(Order $order): JsonResponse
    {
        $order->load('items.product.category');

        return response()->json(['data' => $order]);
    }

    public function update(Request $request, Order $order): JsonResponse
    {
        $data = $request->validate([
            'status' => 'sometimes|in:pending,paid,processed,completed,cancelled',
            'payment_method' => 'nullable|string|max:100',
            'notes' => 'nullable|string',
        ]);

        if (isset($data['status']) && $data['status'] === 'paid' && !$order->paid_at) {
            $data['paid_at'] = now();
        }

        $order->update($data);

        return response()->json(['message' => 'Pesanan berhasil diupdate', 'data' => $order->load('items.product.category')]);
    }

    public function destroy(Order $order): JsonResponse
    {
        $order->delete();

        return response()->json(['message' => 'Pesanan berhasil dihapus']);
    }
}
