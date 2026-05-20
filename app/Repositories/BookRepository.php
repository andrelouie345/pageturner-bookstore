<?php

namespace App\Repositories;

use App\Models\Book;
use Illuminate\Pagination\CursorPaginator;

class BookRepository
{
    public function activeCatalog(int $perPage = 100, ?string $cursor = null): CursorPaginator
    {
        return Book::select([
                'books.id',
                'books.isbn',
                'books.title',
                'books.author',
                'books.publisher',
                'books.format',
                'books.price',
                'books.stock_quantity',
                'books.published_at',
                'books.category_id',
            ])
            ->with(['category:id,name,slug'])
            ->where('books.is_active', true)
            ->orderBy('books.published_at', 'desc')
            ->orderBy('books.id', 'desc')
            ->cursorPaginate($perPage, ['*'], 'cursor', $cursor);
    }

    public function findByIsbn(string $isbn): ?Book
    {
        return Book::select([
                'id',
                'isbn',
                'title',
                'author',
                'publisher',
                'format',
                'price',
                'stock_quantity',
                'published_at',
                'category_id',
                'is_active',
            ])
            ->where('isbn', $isbn)
            ->first();
    }

    public function categoryFilter(int $categoryId, int $perPage = 100, ?string $cursor = null): CursorPaginator
    {
        return Book::select([
                'books.id',
                'books.isbn',
                'books.title',
                'books.author',
                'books.publisher',
                'books.format',
                'books.price',
                'books.stock_quantity',
                'books.published_at',
                'books.category_id',
            ])
            ->with(['category:id,name,slug'])
            ->where('books.is_active', true)
            ->where('books.category_id', $categoryId)
            ->orderBy('books.published_at', 'desc')
            ->orderBy('books.id', 'desc')
            ->cursorPaginate($perPage, ['*'], 'cursor', $cursor);
    }
}
