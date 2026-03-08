@extends('layouts.app')
@section('title', $category->name . ' - PageTurner')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-light border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary">Home</a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <a href="{{ route('categories.index') }}" class="text-gray-500 hover:text-primary">Categories</a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <span class="text-primary font-medium">{{ $category->name }}</span>
        </div>
    </div>
</nav>

<!-- Category Header -->
<section class="bg-gradient-to-r from-primary to-secondary text-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <div class="w-20 h-20 bg-white bg-opacity-20 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-book text-white text-3xl"></i>
            </div>
            <h1 class="text-4xl font-bold mb-4">{{ $category->name }}</h1>
            <p class="text-xl text-gray-200 mb-6">{{ $category->description ?: 'Explore our collection of books in this category.' }}</p>
            <div class="flex items-center justify-center space-x-6">
                <div class="text-center">
                    <div class="text-3xl font-bold">{{ $category->books_count ?? $books->total() }}</div>
                    <div class="text-gray-300">Books Available</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Search and Filter -->
<section class="bg-light py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
            <form action="{{ route('categories.show', $category) }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Search in {{ $category->name }}</label>
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" 
                                   placeholder="Search books by title or author..." 
                                   class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                            <i class="fas fa-search absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400"></i>
                        </div>
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="w-full btn btn-primary">
                            <i class="fas fa-search mr-2"></i> Search Books
                        </button>
                    </div>
                </div>
                @if(request('search'))
                    <div class="flex items-center justify-between">
                        <div class="text-sm text-gray-600">
                            Showing results for: <span class="font-medium">"{{ request('search') }}"</span>
                            <a href="{{ route('categories.show', $category) }}" class="text-primary hover:underline ml-2">Clear search</a>
                        </div>
                    </div>
                @endif
            </form>
        </div>
    </div>
</section>

<!-- Books Grid -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-2xl font-bold text-primary">
                {{ request('search') ? 'Search Results' : 'All Books' }} in {{ $category->name }}
            </h2>
            <div class="text-sm text-gray-600">
                {{ $books->total() }} books found
            </div>
        </div>

        @if($books->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                @foreach($books as $book)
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
                            
                            @if($book->stock_quantity <= 5 && $book->stock_quantity > 0)
                                <div class="absolute top-2 right-2 bg-yellow-500 text-white px-2 py-1 rounded text-xs font-medium">
                                    Only {{ $book->stock_quantity }} left
                                </div>
                            @elseif($book->stock_quantity == 0)
                                <div class="absolute top-2 right-2 bg-red-500 text-white px-2 py-1 rounded text-xs font-medium">
                                    Out of Stock
                                </div>
                            @endif
                            
                            <div class="p-6">
                                <h3 class="font-semibold text-lg text-primary mb-2 group-hover:text-gray-800 transition-colors line-clamp-2">
                                    {{ $book->title }}
                                </h3>
                                <p class="text-sm text-gray-600 mb-3">by {{ $book->author }}</p>
                                
                                <div class="flex items-center justify-between mb-4">
                                    <span class="text-2xl font-bold text-primary">${{ number_format($book->price, 2) }}</span>
                                    @if($book->average_rating > 0)
                                        <div class="flex items-center">
                                            <div class="flex text-yellow-400">
                                                @for($i = 1; $i <= 5; $i++)
                                                    <i class="fas fa-star text-sm {{ $i <= round($book->average_rating) ? '' : 'text-gray-300' }}"></i>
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
                                    @endif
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
            <div class="text-center py-16">
                <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-700 mb-2">
                    {{ request('search') ? 'No Books Found' : 'No Books in This Category' }}
                </h3>
                <p class="text-gray-500 mb-6">
                    {{ request('search') ? 'Try adjusting your search terms.' : 'Check back later for new additions.' }}
                </p>
                <div class="space-x-4">
                    @if(request('search'))
                        <a href="{{ route('categories.show', $category) }}" class="btn btn-primary">Clear Search</a>
                    @endif
                    <a href="{{ route('books.index') }}" class="btn btn-outline">Browse All Books</a>
                </div>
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
@endsection

<style>
.btn {
    @apply px-4 py-2 rounded-md font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2;
}

.btn-primary {
    @apply bg-primary text-white hover:bg-gray-800 focus:ring-primary;
}

.btn-outline {
    @apply border-2 border-primary text-primary hover:bg-primary hover:text-white focus:ring-primary;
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
