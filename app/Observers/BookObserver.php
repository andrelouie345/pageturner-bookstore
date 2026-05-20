<?php

namespace App\Observers;

use App\Models\Book;
use App\Services\BookCacheService;

class BookObserver
{
    protected BookCacheService $cacheService;

    public function __construct()
    {
        $this->cacheService = resolve(BookCacheService::class);
    }

    public function saved(Book $book): void
    {
        $this->cacheService->invalidateBook($book);
    }

    public function deleted(Book $book): void
    {
        $this->cacheService->invalidateBook($book);
    }
}
