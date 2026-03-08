<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Http\Controllers\CartController;
use App\Notifications\OrderPlacedNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Auth::user()->orders()->with('items')->latest()->paginate(10);
        return view('orders.index', compact('orders'));
    }

    /**
     * Show the form for creating a new resource (checkout form)
     */
    public function create()
    {
        $cart = session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $total = CartController::calculateTotal($cart);
        $user = Auth::user();
        
        return view('orders.create', compact('cart', 'total', 'user'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'shipping_address' => 'required|string|min:10|max:500',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        try {
            DB::beginTransaction();

            $total = CartController::calculateTotal($cart);
            $user = Auth::user();

            // Create order
            $order = Order::create([
                'user_id' => $user->id,
                'total_amount' => $total,
                'status' => 'pending',
                'shipping_address' => $request->input('shipping_address'),
            ]);

            // Create order items
            foreach ($cart as $bookId => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'book_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                ]);
            }

            DB::commit();

            // Send order placed notification
            $user->notify(new OrderPlacedNotification($order));

            // Clear cart
            session()->forget('cart');

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Order placed successfully! Your order is pending confirmation.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred while processing your order. Please try again.');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        // Ensure user can only view their own orders
        if ($order->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        $order->load('items.book');
        
        return view('orders.show', compact('order'));
    }

    /**
     * Show the form for editing the resource (admin only)
     */
    public function edit(Order $order)
    {
        // Admin only
        abort_if(!Auth::user() || !Auth::user()->isAdmin(), 403);
        
        return view('orders.edit', compact('order'));
    }

    /**
     * Update the specified resource in storage (admin - update status).
     */
    public function update(Request $request, Order $order)
    {
        // Admin only
        abort_if(!Auth::user() || !Auth::user()->isAdmin(), 403);

        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update([
            'status' => $request->input('status'),
        ]);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order status updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Order $order)
    {
        // Delete associated items
        $order->items()->delete();
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'Order deleted successfully!');
    }
}
