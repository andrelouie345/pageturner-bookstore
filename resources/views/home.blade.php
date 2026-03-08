@extends('layouts.app')
@section('title', 'PageTurner - Online Bookstore')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-primary to-secondary text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">Welcome to PageTurner</h1>
            <p class="text-xl md:text-2xl text-gray-200 mb-8 max-w-3xl mx-auto">
                Discover your next favorite book from our carefully curated collection of bestsellers, classics, and hidden gems.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('books.index') }}" class="btn btn-white">
                    <i class="fas fa-book-open mr-2"></i> Browse Books
                </a>
                <a href="{{ route('categories.index') }}" class="btn btn-outline">
                    <i class="fas fa-th-large mr-2"></i> View Categories
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="bg-light py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
            <form action="{{ route('books.index') }}" method="GET" class="relative">
                <input type="text" name="search" placeholder="Search for books, authors, or ISBN..." 
                       class="w-full px-6 py-4 pr-12 text-lg border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                <button type="submit" class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-primary text-white p-3 rounded-lg hover:bg-gray-800 transition-colors">
                    <i class="fas fa-search"></i>
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-primary mb-4">Browse by Category</h2>
            <p class="text-lg text-gray-600">Find books that match your interests</p>
        </div>
        
        @if(isset($categories) && $categories->count() > 0)
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($categories as $category)
                    <a href="{{ route('categories.show', $category) }}" 
                       class="group bg-light border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-all duration-300 hover:border-primary">
                        <div class="text-center">
                            <div class="w-16 h-16 bg-primary rounded-full flex items-center justify-center mx-auto mb-4 group-hover:bg-gray-800 transition-colors">
                                <i class="fas fa-book text-white text-xl"></i>
                            </div>
                            <h3 class="font-semibold text-lg text-primary group-hover:text-gray-800 transition-colors">{{ $category->name }}</h3>
                            <p class="text-sm text-gray-500 mt-1">{{ $category->books_count ?? 0 }} books</p>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-folder-open text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500">No categories available yet.</p>
            </div>
        @endif
    </div>
</section>

<!-- Featured Books Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-12">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-primary mb-2">Featured Books</h2>
                <p class="text-lg text-gray-600">Handpicked selections from our collection</p>
            </div>
            <a href="{{ route('books.index') }}" class="btn btn-outline">
                View All <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
        
        @if(isset($featuredBooks) && $featuredBooks->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($featuredBooks as $book)
                    <div class="book-card group">
                        <div class="relative overflow-hidden rounded-lg bg-white shadow-sm border border-gray-200 hover:shadow-xl transition-all duration-300">
                            @if($book->cover_image)
                                <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                     alt="{{ $book->title }}" 
                                     class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-64 bg-gradient-to-br from-primary to-secondary flex items-center justify-center">
                                    <i class="fas fa-book text-white text-4xl"></i>
                                </div>
                            @endif
                            
                            <div class="p-6">
                                <div class="mb-2">
                                    <span class="text-xs font-medium text-primary bg-light px-2 py-1 rounded">{{ $book->category->name ?? 'Uncategorized' }}</span>
                                </div>
                                <h3 class="font-semibold text-lg text-primary mb-2 group-hover:text-gray-800 transition-colors line-clamp-2">{{ $book->title }}</h3>
                                <p class="text-sm text-gray-600 mb-3">by {{ $book->author }}</p>
                                
                                <div class="flex items-center justify-between mb-4">
                                    <span class="text-2xl font-bold text-primary">${{ number_format($book->price, 2) }}</span>
                                    @if($book->average_rating > 0)
                                        <div class="flex items-center">
                                            <div class="flex text-yellow-400">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star {{ $i <= round($book->average_rating) ? '' : 'text-gray-300' }}"></i>
                                                @endfor
                                            </div>
                                            <span class="text-xs text-gray-500 ml-1">({{ $book->reviews_count ?? 0 }})</span>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="flex gap-2">
                                    <a href="{{ route('books.show', $book) }}" 
                                       class="flex-1 btn btn-primary text-sm py-2">
                                        View Details
                                    </a>
                                    @if($book->stock_quantity > 0)
                                        <button class="btn btn-outline text-sm py-2">
                                            <i class="fas fa-cart-plus"></i>
                                        </button>
                                    @else
                                        <span class="flex-1 text-center text-sm text-red-500 py-2">Out of Stock</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-12">
                <i class="fas fa-book text-6xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No books available at the moment. Check back soon!</p>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.books.create') }}" class="btn btn-primary mt-4">
                            <i class="fas fa-plus mr-2"></i> Add First Book
                        </a>
                    @endif
                @endauth
            </div>
        @endif
    </div>
</section>

<!-- Stats Section -->
<section class="bg-primary text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold mb-2">{{ App\Models\Book::count() }}</div>
                <div class="text-gray-300">Books Available</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">{{ App\Models\Category::count() }}</div>
                <div class="text-gray-300">Categories</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">{{ App\Models\Review::count() }}</div>
                <div class="text-gray-300">Customer Reviews</div>
            </div>
            <div>
                <div class="text-4xl font-bold mb-2">{{ App\Models\Order::count() }}</div>
                <div class="text-gray-300">Orders Fulfilled</div>
            </div>
        </div>
    </div>
</section>
@endsection

<style>
.btn-white {
    @apply bg-white text-primary hover:bg-gray-100 font-medium px-6 py-3 rounded-lg transition-all duration-200;
}

.btn-outline {
    @apply border-2 border-primary text-primary hover:bg-primary hover:text-white font-medium px-6 py-3 rounded-lg transition-all duration-200;
}

.book-card {
    @apply transform transition-all duration-300 hover:-translate-y-1;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
