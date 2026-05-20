<?php

namespace App\Services;

use App\Models\Book;
use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Support\Facades\Cache;

class BookCacheService
{
    protected CacheRepository $cache;

    public function __construct()
    {
        $this->cache = Cache::store();
    }

    public function getBookByIsbn(string $isbn): ?Book
    {
        $cacheKey = "book:isbn:{$isbn}";

        return $this->cache->remember($cacheKey, 3600, function () use ($isbn) {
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
            ])->where('isbn', $isbn)->first();
        });
    }

    public function rememberCategoryPage(int $categoryId, int $page, callable $callback)
    {
        $cacheKey = "category:{$categoryId}:page:{$page}";

        return $this->cache->tags(["category:{$categoryId}"])->remember($cacheKey, 3600, $callback);
    }

    public function rememberCatalogPage(int $page, callable $callback)
    {
        $cacheKey = "catalog:page:{$page}";

        return $this->cache->tags(['catalog'])->remember($cacheKey, 300, $callback);
    }

    public function invalidateBook(Book $book): void
    {
        Cache::forget("book:isbn:{$book->isbn}");
        Cache::tags(["category:{$book->category_id}"])->flush();
        Cache::tags(['catalog'])->flush();
    }

    public function invalidateCategory(int $categoryId): void
    {
        Cache::tags(["category:{$categoryId}"])->flush();
    }
}
