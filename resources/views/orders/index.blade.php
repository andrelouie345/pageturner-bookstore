@extends('layouts.app')
@section('title', 'My Orders - PageTurner')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-light border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary">Home</a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <span class="text-primary font-medium">My Orders</span>
        </div>
    </div>
</nav>

<!-- My Orders Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900">My Orders</h1>
            <a href="{{ route('books.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-bag mr-2"></i> Continue Shopping
            </a>
        </div>

        @if($orders->isEmpty())
            <!-- No Orders Message -->
            <div class="text-center py-12">
                <div class="mb-6">
                    <i class="fas fa-box text-gray-300 text-6xl"></i>
                </div>
                <h2 class="text-2xl font-semibold text-gray-700 mb-4">No orders yet</h2>
                <p class="text-gray-500 mb-6">Start shopping and place your first order!</p>
                <a href="{{ route('books.index') }}" class="inline-block btn btn-primary">
                    <i class="fas fa-book mr-2"></i> Browse Books
                </a>
            </div>
        @else
            <!-- Orders List -->
            <div class="grid gap-6">
                @foreach($orders as $order)
                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition">
                        <div class="p-6 bg-light border-b border-gray-200">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <!-- Order ID -->
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Order ID</p>
                                    <p class="font-semibold text-gray-900">#{{ $order->id }}</p>
                                </div>
                                
                                <!-- Order Date -->
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Order Date</p>
                                    <p class="font-semibold text-gray-900">{{ $order->created_at->format('M d, Y') }}</p>
                                </div>
                                
                                <!-- Total Amount -->
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Total Amount</p>
                                    <p class="font-semibold text-primary text-lg">${{ number_format($order->total_amount, 2) }}</p>
                                </div>
                                
                                <!-- Status Badge -->
                                <div>
                                    <p class="text-sm text-gray-600 mb-1">Status</p>
                                    <div class="flex items-center gap-2">
                                        @if($order->status === 'pending')
                                            <span class="inline-flex items-center px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">
                                                <i class="fas fa-clock mr-1"></i> Pending
                                            </span>
                                        @elseif($order->status === 'processing')
                                            <span class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium">
                                                <i class="fas fa-cogs mr-1"></i> Processing
                                            </span>
                                        @elseif($order->status === 'shipped')
                                            <span class="inline-flex items-center px-3 py-1 bg-purple-100 text-purple-800 rounded-full text-sm font-medium">
                                                <i class="fas fa-truck mr-1"></i> Shipped
                                            </span>
                                        @elseif($order->status === 'delivered')
                                            <span class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                                                <i class="fas fa-check-circle mr-1"></i> Delivered
                                            </span>
                                        @elseif($order->status === 'cancelled')
                                            <span class="inline-flex items-center px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">
                                                <i class="fas fa-times-circle mr-1"></i> Cancelled
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Order Items Preview -->
                        <div class="p-6">
                            <p class="text-sm font-semibold text-gray-700 mb-3">Items ({{ $order->items->count() }})</p>
                            <div class="space-y-2">
                                @foreach($order->items as $item)
                                    <div class="flex justify-between text-sm text-gray-600">
                                        <span>{{ $item->book->title }} × {{ $item->quantity }}</span>
                                        <span class="font-semibold">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <!-- View Details Button -->
                        <div class="px-6 py-4 bg-light border-t border-gray-200">
                            <a href="{{ route('orders.show', $order) }}" class="inline-flex items-center text-primary hover:text-primary-dark transition font-medium">
                                View Details <i class="fas fa-arrow-right ml-2"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-8">
                {{ $orders->links() }}
            </div>
        @endif
    </div>
</section>
@endsection
