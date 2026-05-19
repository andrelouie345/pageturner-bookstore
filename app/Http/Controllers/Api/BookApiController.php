<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookApiController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category');

        if ($request->filled('search')) {
            $search = $request->query('search');
            $query->where(fn($q) => $q->where('title', 'like', "%{$search}%")
                ->orWhere('author', 'like', "%{$search}%")
                ->orWhere('isbn', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%"));
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->query('category'));
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->query('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->query('max_price'));
        }

        if ($request->boolean('in_stock')) {
            $query->where('stock_quantity', '>', 0);
        }

        $books = $query->paginate($request->query('per_page', 20));

        return response()->json($books->through(fn($book) => [
            'id' => $book->id,
            'isbn' => $book->isbn,
            'title' => $book->title,
            'author' => $book->author,
            'price' => $book->price,
            'stock_quantity' => $book->stock_quantity,
            'category' => $book->category?->name,
            'description' => $book->description,
            'created_at' => $book->created_at?->toIso8601String(),
        ]));
    }

    public function show(Book $book)
    {
        return response()->json([
            'id' => $book->id,
            'isbn' => $book->isbn,
            'title' => $book->title,
            'author' => $book->author,
            'price' => $book->price,
            'stock_quantity' => $book->stock_quantity,
            'category' => $book->category?->name,
            'description' => $book->description,
            'created_at' => $book->created_at?->toIso8601String(),
        ]);
    }
}
