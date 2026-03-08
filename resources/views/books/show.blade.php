@extends('layouts.app')
@section('title', $book->title . ' - PageTurner')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-light border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary">Home</a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <a href="{{ route('books.index') }}" class="text-gray-500 hover:text-primary">Books</a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <span class="text-primary font-medium">{{ $book->title }}</span>
        </div>
    </div>
</nav>

<!-- Book Details -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- Book Cover -->
            <div class="lg:col-span-1">
                <div class="sticky top-24">
                    <div class="bg-light rounded-lg p-8 shadow-sm border border-gray-200">
                        @if($book->cover_image)
                            <img src="{{ asset('storage/' . $book->cover_image) }}" 
                                 alt="{{ $book->title }}" 
                                 class="w-full h-auto object-cover rounded-lg shadow-md">
                        @else
                            <div class="w-full h-96 bg-gradient-to-br from-primary to-secondary rounded-lg flex items-center justify-center">
                                <i class="fas fa-book text-white text-6xl"></i>
                            </div>
                        @endif
                        
                        <!-- Stock Status -->
                        <div class="mt-6 text-center">
                            @if($book->stock_quantity > 0)
                                <div class="inline-flex items-center px-4 py-2 bg-green-50 text-green-800 rounded-full text-sm font-medium">
                                    <i class="fas fa-check-circle mr-2"></i>
                                    In Stock ({{ $book->stock_quantity }} available)
                                </div>
                            @else
                                <div class="inline-flex items-center px-4 py-2 bg-red-50 text-red-800 rounded-full text-sm font-medium">
                                    <i class="fas fa-times-circle mr-2"></i>
                                    Out of Stock
                                </div>
                            @endif
                        </div>
                        
                        <!-- Price and Actions -->
                        <div class="mt-6 text-center">
                            <div class="text-3xl font-bold text-primary mb-4">${{ number_format($book->price, 2) }}</div>
                            @auth
                                @if($book->stock_quantity > 0)
                                    <form action="{{ route('cart.add', $book) }}" method="POST" class="mb-3">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="quantity" class="block text-sm font-semibold text-gray-700 mb-2">Quantity</label>
                                            <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $book->stock_quantity }}" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-center focus:ring-2 focus:ring-primary focus:border-transparent">
                                        </div>
                                        <button type="submit" class="w-full btn btn-primary">
                                            <i class="fas fa-shopping-cart mr-2"></i> Add to Cart
                                        </button>
                                    </form>
                                @endif
                                <button class="w-full btn btn-outline">
                                    <i class="fas fa-heart mr-2"></i> Add to Wishlist
                                </button>
                            @else
                                <a href="{{ route('login') }}" class="block w-full btn btn-primary mb-3">
                                    <i class="fas fa-shopping-cart mr-2"></i> Login to Buy
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            <!-- Book Information -->
            <div class="lg:col-span-2">
                <!-- Header -->
                <div class="mb-8">
                    <div class="flex items-center space-x-3 mb-4">
                        <span class="text-xs font-medium text-primary bg-light px-3 py-1 rounded-full">
                            {{ $book->category->name ?? 'Uncategorized' }}
                        </span>
                        @if($book->average_rating > 0)
                            <div class="flex items-center">
                                <div class="flex text-yellow-400">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= round($book->average_rating) ? '' : 'text-gray-300' }}"></i>
                                    @endfor
                                </div>
                                <span class="text-sm text-gray-600 ml-2">
                                    {{ number_format($book->average_rating, 1) }} ({{ $book->reviews_count ?? $book->reviews->count() }} reviews)
                                </span>
                            </div>
                        @endif
                    </div>
                    
                    <h1 class="text-4xl font-bold text-primary mb-2">{{ $book->title }}</h1>
                    <p class="text-xl text-gray-600 mb-4">by {{ $book->author }}</p>
                    
                    @if($book->isbn)
                        <p class="text-sm text-gray-500">
                            <i class="fas fa-barcode mr-2"></i> ISBN: {{ $book->isbn }}
                        </p>
                    @endif
                </div>

                <!-- Description -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-primary mb-4">Description</h2>
                    <div class="prose prose-gray max-w-none">
                        <p class="text-gray-700 leading-relaxed">{{ $book->description ?: 'No description available for this book.' }}</p>
                    </div>
                </div>

                <!-- Book Details -->
                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-primary mb-4">Book Details</h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-light p-4 rounded-lg">
                            <p class="text-sm text-gray-500 mb-1">Author</p>
                            <p class="font-medium text-primary">{{ $book->author }}</p>
                        </div>
                        <div class="bg-light p-4 rounded-lg">
                            <p class="text-sm text-gray-500 mb-1">Category</p>
                            <p class="font-medium text-primary">{{ $book->category->name ?? 'Uncategorized' }}</p>
                        </div>
                        @if($book->isbn)
                            <div class="bg-light p-4 rounded-lg">
                                <p class="text-sm text-gray-500 mb-1">ISBN</p>
                                <p class="font-medium text-primary">{{ $book->isbn }}</p>
                            </div>
                        @endif
                        <div class="bg-light p-4 rounded-lg">
                            <p class="text-sm text-gray-500 mb-1">Stock</p>
                            <p class="font-medium text-primary">{{ $book->stock_quantity }} copies</p>
                        </div>
                    </div>
                </div>

                <!-- Admin Actions -->
                @auth
                    @if(auth()->user()->isAdmin())
                        <div class="flex space-x-4">
                            <a href="{{ route('admin.books.edit', $book) }}" class="btn btn-outline">
                                <i class="fas fa-edit mr-2"></i> Edit Book
                            </a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this book?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn bg-red-500 text-white hover:bg-red-600">
                                    <i class="fas fa-trash mr-2"></i> Delete Book
                                </button>
                            </form>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</section>

<!-- Reviews Section -->
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-bold text-primary">Customer Reviews</h2>
            @auth
                <button onclick="document.getElementById('reviewForm').scrollIntoView({behavior: 'smooth'})" 
                        class="btn btn-primary">
                    <i class="fas fa-pen mr-2"></i> Write a Review
                </button>
            @endauth
        </div>

        @auth
            <!-- Review Form -->
            <div id="reviewForm" class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-8">
                <h3 class="text-xl font-semibold text-primary mb-4">Write a Review</h3>
                <form action="{{ route('reviews.store', $book) }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                            <select name="rating" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent">
                                <option value="">Select rating</option>
                                @for($i = 5; $i >= 1; $i--)
                                    <option value="{{ $i }}">{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Comment</label>
                        <textarea name="comment" rows="4" required
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent"
                                  placeholder="Share your thoughts about this book..."></textarea>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane mr-2"></i> Submit Review
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-8 text-center">
                <i class="fas fa-info-circle text-blue-500 text-2xl mb-3"></i>
                <p class="text-blue-800">
                    <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:underline">Login</a> 
                    to write a review for this book.
                </p>
            </div>
        @endif

        <!-- Reviews List -->
        <div class="space-y-6">
            @forelse($book->reviews as $review)
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex justify-between items-start mb-4">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-primary rounded-full flex items-center justify-center">
                                <span class="text-white font-medium">{{ substr($review->user->name, 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="font-semibold text-primary">{{ $review->user->name }}</p>
                                <div class="flex items-center">
                                    <div class="flex text-yellow-400">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star text-sm {{ $i <= $review->rating ? '' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                    <span class="text-sm text-gray-500 ml-2">{{ $review->created_at->format('M d, Y') }}</span>
                                </div>
                            </div>
                        </div>
                        
                        @if(auth()->check() && (auth()->id() === $review->user_id || auth()->user()->isAdmin()))
                            <form action="{{ route('reviews.destroy', $review) }}" method="POST" onsubmit="return confirm('Delete this review?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700 transition-colors">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                    <p class="text-gray-700 leading-relaxed">{{ $review->comment }}</p>
                </div>
            @empty
                <div class="text-center py-12">
                    <i class="fas fa-comment-slash text-6xl text-gray-300 mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-700 mb-2">No Reviews Yet</h3>
                    <p class="text-gray-500">Be the first to share your thoughts about this book!</p>
                </div>
            @endforelse
        </div>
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
</style>
