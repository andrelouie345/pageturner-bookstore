<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderApiController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $query = Order::with('items.book')->where('user_id', $user->id);

        if ($user->isAdmin() && $request->filled('customer_id')) {
            $query->where('user_id', $request->query('customer_id'));
        }

        $orders = $query->paginate($request->query('per_page', 20));

        return response()->json($orders->through(fn($order) => [
            'id' => $order->id,
            'status' => $order->status,
            'total_amount' => $order->total_amount,
            'shipping_address' => $order->shipping_address,
            'created_at' => $order->created_at?->toIso8601String(),
            'items' => $order->items->map(fn($item) => [
                'book_id' => $item->book_id,
                'title' => $item->book?->title,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ]),
        ]));
    }

    public function show(Request $request, Order $order)
    {
        $user = $request->user();

        if (! $user || (! $user->isAdmin() && $order->user_id !== $user->id)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        return response()->json([
            'id' => $order->id,
            'status' => $order->status,
            'total_amount' => $order->total_amount,
            'shipping_address' => $order->shipping_address,
            'created_at' => $order->created_at?->toIso8601String(),
            'items' => $order->items->map(fn($item) => [
                'book_id' => $item->book_id,
                'title' => $item->book?->title,
                'quantity' => $item->quantity,
                'price' => $item->price,
            ]),
        ]);
    }
}
