@extends('layouts.app')
@section('title', 'All Books - PageTurner')

@section('content')
<!-- Header Section -->
<div class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-primary">All Books</h1>
                <p class="text-gray-600 mt-1">{{ $books->total() }} books found</p>
            </div>
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.books.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-2"></i> Add New Book
                    </a>
                @endif
            @endauth
        </div>
    </div>
</div>

<!-- Advanced Search & Filter Section -->
<section class="bg-light py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form action="{{ route('books.index') }}" method="GET" id="filterForm" class="space-y-6">
            <!-- Main Search Bar -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                           placeholder="Search books by title, author, ISBN, or description..." 
                           class="w-full pl-12 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-base">
                    <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                </div>
            </div>

            <!-- Filters Row -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <!-- Category Filter -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                    <label class="block text-sm font-semibold text-gray-900 mb-3">Category</label>
                    <select name="category" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }} ({{ $category->books_count }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Min Price Filter -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                    <label class="block text-sm font-semibold text-gray-900 mb-3">Min Price</label>
                    <input type="number" name="min_price" value="{{ request('min_price') }}" 
                           min="0" step="0.01" 
                           placeholder="$0.00"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                </div>

                <!-- Max Price Filter -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                    <label class="block text-sm font-semibold text-gray-900 mb-3">Max Price</label>
                    <input type="number" name="max_price" value="{{ request('max_price') }}" 
                           min="0" step="0.01" 
                           placeholder="${{ number_format($priceStats->max_price, 2) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                </div>

                <!-- Sort Options -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4">
                    <label class="block text-sm font-semibold text-gray-900 mb-3">Sort By</label>
                    <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent text-sm">
                        <option value="latest" {{ request('sort') === 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Oldest</option>
                        <option value="price_low" {{ request('sort') === 'price_low' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_high" {{ request('sort') === 'price_high' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="rating" {{ request('sort') === 'rating' ? 'selected' : '' }}>Highest Rated</option>
                    </select>
                </div>

                <!-- In Stock Filter -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 flex items-end">
                    <label class="flex items-center cursor-pointer w-full">
                        <input type="checkbox" name="in_stock" value="1" {{ request('in_stock') ? 'checked' : '' }} 
                               class="w-4 h-4 text-primary rounded border-gray-300 focus:ring-primary">
                        <span class="ml-3 text-sm font-semibold text-gray-900">In Stock Only</span>
                    </label>
                </div>
            </div>

            <!-- Filter Actions -->
            <div class="flex flex-col sm:flex-row gap-3 items-center justify-between">
                <div class="text-sm text-gray-600">
                    @if(request('search') || request('category') || request('min_price') || request('max_price') || request('in_stock'))
                        <span class="inline-flex items-center">
                            <i class="fas fa-filter text-primary mr-2"></i>
                            <strong>Active Filters:</strong>
                            @if(request('search'))
                                <span class="ml-2 px-2 py-1 bg-primary text-white text-xs rounded">Search: "{{ request('search') }}"</span>
                            @endif
                            @if(request('category'))
                                @php $selectedCategory = $categories->find(request('category')); @endphp
                                @if($selectedCategory)
                                    <span class="ml-2 px-2 py-1 bg-primary text-white text-xs rounded">{{ $selectedCategory->name }}</span>
                                @endif
                            @endif
                            @if(request('min_price'))
                                <span class="ml-2 px-2 py-1 bg-primary text-white text-xs rounded">Min: ${{ request('min_price') }}</span>
                            @endif
                            @if(request('max_price'))
                                <span class="ml-2 px-2 py-1 bg-primary text-white text-xs rounded">Max: ${{ request('max_price') }}</span>
                            @endif
                            @if(request('in_stock'))
                                <span class="ml-2 px-2 py-1 bg-primary text-white text-xs rounded">In Stock</span>
                            @endif
                        </span>
                    @endif
                </div>
                <div class="flex gap-3 w-full sm:w-auto">
                    <a href="{{ route('books.index') }}" class="flex-1 sm:flex-none btn btn-outline text-center">
                        <i class="fas fa-times mr-2"></i> Clear All
                    </a>
                    <button type="submit" class="flex-1 sm:flex-none btn btn-primary">
                        <i class="fas fa-search mr-2"></i> Apply Filters
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<!-- Books Grid Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($books->count() > 0)
            <!-- Results Info -->
            <div class="mb-8 flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">
                        Showing <strong>{{ $books->count() }}</strong> of <strong>{{ $books->total() }}</strong> books
                        @if(request('search') || request('category') || request('min_price') || request('max_price') || request('in_stock'))
                            with applied filters
                        @endif
                    </p>
                </div>
            </div>

            <!-- Books Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                @foreach($books as $book)
                    <div class="book-card group">
                        <div class="relative overflow-hidden rounded-lg bg-white shadow-sm border border-gray-200 hover:shadow-lg transition-all duration-300 h-full flex flex-col">
                            <!-- Image Container -->
                            <div class="relative overflow-hidden bg-light h-64 flex items-center justify-center flex-shrink-0">
                                @if($book->cover_image && \Illuminate\Support\Facades\Storage::disk('public')->exists($book->cover_image))
                                    <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                         alt="{{ $book->title }}" 
                                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                @else
                                    <svg class="w-32 h-32 text-gray-300" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M4 6h16V4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h5v2H4c-1.1 0-2-.9-2-2V6zm16-4v6h6V2h-6z"/>
                                    </svg>
                                @endif
                                
                                <!-- Stock Badge -->
                                @if($book->stock_quantity <= 5 && $book->stock_quantity > 0)
                                    <div class="absolute top-2 right-2 bg-yellow-500 text-white px-2 py-1 rounded text-xs font-semibold">
                                        {{ $book->stock_quantity }} left
                                    </div>
                                @elseif($book->stock_quantity == 0)
                                    <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded text-xs font-semibold">
                                        Out of Stock
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="p-4 flex flex-col flex-grow">
                                <!-- Category -->
                                <div class="mb-2">
                                    <span class="text-xs font-semibold text-primary bg-light px-2 py-1 rounded inline-block">
                                        {{ $book->category->name ?? 'Uncategorized' }}
                                    </span>
                                </div>

                                <!-- Title -->
                                <h3 class="font-semibold text-sm text-gray-900 mb-1 group-hover:text-primary transition-colors line-clamp-2 min-h-10">
                                    <a href="{{ route('books.show', $book) }}" class="hover:underline">
                                        {{ $book->title }}
                                    </a>
                                </h3>

                                <!-- Author -->
                                <p class="text-xs text-gray-600 mb-2">by <span class="font-medium">{{ $book->author }}</span></p>

                                <!-- Rating -->
                                <div class="flex items-center mb-3">
                                    <div class="flex text-yellow-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star text-xs {{ $i <= round($book->average_rating) ? '' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="text-xs text-gray-500 ml-1">({{ $book->reviews_count ?? 0 }})</span>
                                </div>

                                <!-- Price -->
                                <div class="mb-3 mt-auto pt-3 border-t border-gray-100">
                                    <p class="text-2xl font-bold text-primary">${{ number_format($book->price, 2) }}</p>
                                </div>

                                <!-- Actions -->
                                <div class="flex gap-2">
                                    <a href="{{ route('books.show', $book) }}" 
                                       class="flex-1 btn btn-primary text-sm py-2">
                                        View
                                    </a>
                                    @auth
                                        @if($book->stock_quantity > 0)
                                            <form action="{{ route('cart.add', $book) }}" method="POST" class="w-10">
                                                @csrf
                                                <input type="hidden" name="quantity" value="1">
                                                <button type="submit" class="w-full h-full btn btn-outline text-sm" title="Add to Cart">
                                                    <i class="fas fa-cart-plus"></i>
                                                </button>
                                            </form>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="w-10 btn btn-outline text-sm flex items-center justify-center" title="Login to buy">
                                            <i class="fas fa-cart-plus"></i>
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-12 flex justify-center">
                {{ $books->withQueryString()->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-16">
                <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-2xl font-semibold text-gray-800 mb-2">No books found</h3>
                <p class="text-gray-600 mb-8 max-w-md mx-auto">
                    @if(request('search') || request('category') || request('min_price') || request('max_price') || request('in_stock'))
                        Try adjusting your filters or search criteria.
                    @else
                        Start browsing our collection!
                    @endif
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center">
                    <a href="{{ route('books.index') }}" class="btn btn-primary">
                        <i class="fas fa-sync mr-2"></i> Clear Filters
                    </a>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline">
                        <i class="fas fa-th mr-2"></i> Browse Categories
                    </a>
                </div>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.books.create') }}" class="inline-block btn btn-primary mt-6">
                            <i class="fas fa-plus mr-2"></i> Add First Book
                        </a>
                    @endif
                @endauth
            </div>
        @endif
    </div>
</section>

<style>
.book-card {
    @apply transform transition-all duration-300;
}

.book-card:hover {
    @apply -translate-y-1;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
@endsection
