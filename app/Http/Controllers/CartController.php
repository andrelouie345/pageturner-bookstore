<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Display the shopping cart
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = $this->calculateTotal($cart);
        
        return view('cart.index', compact('cart', 'total'));
    }

    /**
     * Add a book to the cart
     */
    public function add(Request $request, Book $book)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:' . $book->stock_quantity,
        ]);

        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity', 1);

        if (isset($cart[$book->id])) {
            // If book already in cart, increase quantity
            $newQuantity = $cart[$book->id]['quantity'] + $quantity;
            if ($newQuantity > $book->stock_quantity) {
                return back()->with('error', 'Requested quantity exceeds available stock.');
            }
            $cart[$book->id]['quantity'] = $newQuantity;
        } else {
            // Add new book to cart
            $cart[$book->id] = [
                'id' => $book->id,
                'title' => $book->title,
                'author' => $book->author,
                'price' => $book->price,
                'quantity' => $quantity,
                'cover_image' => $book->cover_image,
            ];
        }

        session()->put('cart', $cart);

        return back()->with('success', $book->title . ' added to cart!');
    }

    /**
     * Update cart item quantity
     */
    public function update(Request $request, $bookId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:0',
        ]);

        $cart = session()->get('cart', []);
        $quantity = $request->input('quantity');
        $book = Book::findOrFail($bookId);

        if ($quantity <= 0) {
            // Remove item if quantity is 0
            unset($cart[$bookId]);
        } else {
            if ($quantity > $book->stock_quantity) {
                return back()->with('error', 'Requested quantity exceeds available stock.');
            }
            $cart[$bookId]['quantity'] = $quantity;
        }

        session()->put('cart', $cart);

        return back()->with('success', 'Cart updated!');
    }

    /**
     * Remove a book from the cart
     */
    public function remove($bookId)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$bookId])) {
            unset($cart[$bookId]);
            session()->put('cart', $cart);
            return back()->with('success', 'Item removed from cart!');
        }

        return back()->with('error', 'Item not found in cart.');
    }

    /**
     * Clear the cart
     */
    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared!');
    }

    /**
     * Get cart count for display
     */
    public static function getCartCount()
    {
        $cart = session()->get('cart', []);
        return count($cart);
    }

    /**
     * Calculate cart total
     */
    public static function calculateTotal($cart)
    {
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }
}
