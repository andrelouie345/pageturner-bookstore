@extends('layouts.app')
@section('title', 'Order #' . $order->id . ' - PageTurner')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-light border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary">Home</a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <a href="{{ route('orders.index') }}" class="text-gray-500 hover:text-primary">My Orders</a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <span class="text-primary font-medium">Order #{{ $order->id }}</span>
        </div>
    </div>
</nav>

<!-- Order Details Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Order Header -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 pb-8 border-b border-gray-200">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 mb-2">Order #{{ $order->id }}</h1>
                <p class="text-gray-600">
                    <i class="fas fa-calendar mr-2"></i>
                    Placed on {{ $order->created_at->format('F d, Y \a\t g:i A') }}
                </p>
            </div>

            <!-- Status Badge -->
            <div class="mt-4 md:mt-0">
                @if($order->status === 'pending')
                    <div class="inline-flex items-center px-4 py-2 bg-yellow-100 text-yellow-800 rounded-full text-sm font-semibold">
                        <i class="fas fa-clock mr-2"></i> Pending
                    </div>
                @elseif($order->status === 'processing')
                    <div class="inline-flex items-center px-4 py-2 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
                        <i class="fas fa-cogs mr-2"></i> Processing
                    </div>
                @elseif($order->status === 'shipped')
                    <div class="inline-flex items-center px-4 py-2 bg-purple-100 text-purple-800 rounded-full text-sm font-semibold">
                        <i class="fas fa-truck mr-2"></i> Shipped
                    </div>
                @elseif($order->status === 'delivered')
                    <div class="inline-flex items-center px-4 py-2 bg-green-100 text-green-800 rounded-full text-sm font-semibold">
                        <i class="fas fa-check-circle mr-2"></i> Delivered
                    </div>
                @elseif($order->status === 'cancelled')
                    <div class="inline-flex items-center px-4 py-2 bg-red-100 text-red-800 rounded-full text-sm font-semibold">
                        <i class="fas fa-times-circle mr-2"></i> Cancelled
                    </div>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Order Items and Shipping -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Order Items -->
                <div class="bg-light rounded-lg overflow-hidden border border-gray-200">
                    <div class="bg-white border-b border-gray-200 px-6 py-4">
                        <h2 class="text-xl font-bold text-gray-900">
                            <i class="fas fa-box mr-2 text-primary"></i> Order Items
                        </h2>
                    </div>

                    <div class="divide-y divide-gray-200">
                        @foreach($order->items as $item)
                            <div class="p-6 hover:bg-white transition">
                                <div class="flex gap-4">
                                    <!-- Book Cover -->
                                    @if($item->book->cover_image)
                                        <img src="{{ asset('storage/' . $item->book->cover_image) }}" alt="{{ $item->book->title }}" class="w-20 h-28 object-cover rounded border border-gray-200">
                                    @else
                                        <div class="w-20 h-28 bg-gradient-to-br from-primary to-secondary rounded flex items-center justify-center">
                                            <i class="fas fa-book text-white text-lg"></i>
                                        </div>
                                    @endif

                                    <!-- Book Details -->
                                    <div class="flex-1">
                                        <a href="{{ route('books.show', $item->book) }}" class="text-lg font-semibold text-primary hover:text-primary-dark transition">
                                            {{ $item->book->title }}
                                        </a>
                                        <p class="text-gray-600 mb-2">by {{ $item->book->author }}</p>
                                        <p class="text-sm text-gray-500">ISBN: {{ $item->book->isbn }}</p>
                                    </div>

                                    <!-- Price and Quantity -->
                                    <div class="text-right">
                                        <p class="text-sm text-gray-600 mb-2">Unit Price</p>
                                        <p class="font-semibold text-gray-900 text-lg">${{ number_format($item->price, 2) }}</p>
                                        <p class="text-sm text-gray-600 mt-3">Quantity: <span class="font-semibold">{{ $item->quantity }}</span></p>
                                    </div>

                                    <!-- Subtotal -->
                                    <div class="text-right ml-6">
                                        <p class="text-sm text-gray-600 mb-2">Subtotal</p>
                                        <p class="font-bold text-primary text-lg">${{ number_format($item->price * $item->quantity, 2) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="bg-light rounded-lg border border-gray-200 p-6">
                    <h2 class="text-xl font-bold text-gray-900 mb-4">
                        <i class="fas fa-map-marker-alt mr-2 text-primary"></i> Shipping Address
                    </h2>
                    <div class="bg-white border border-gray-200 rounded p-4">
                        <p class="text-gray-900 font-semibold mb-1">{{ $order->user->name }}</p>
                        <p class="text-gray-600 text-sm whitespace-pre-wrap">{{ $order->shipping_address }}</p>
                        <p class="text-gray-600 text-sm mt-3">
                            <i class="fas fa-envelope mr-2 text-primary"></i> {{ $order->user->email }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <!-- Main Summary Card -->
                <div class="bg-light border border-gray-200 rounded-lg p-6 sticky top-24 space-y-6">
                    <h2 class="text-xl font-bold text-gray-900">
                        <i class="fas fa-receipt mr-2 text-primary"></i> Order Summary
                    </h2>

                    <!-- Items Count -->
                    <div class="pb-4 border-b border-gray-300">
                        <p class="text-sm text-gray-600 mb-1">Total Items</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $order->items->count() }}</p>
                    </div>

                    <!-- Items Breakdown -->
                    <div class="pb-4 border-b border-gray-300">
                        <p class="text-sm font-semibold text-gray-700 mb-3">Items Breakdown</p>
                        <div class="space-y-2">
                            @foreach($order->items as $item)
                                <div class="flex justify-between text-sm text-gray-600">
                                    <span>{{ substr($item->book->title, 0, 15) }}{{ strlen($item->book->title) > 15 ? '...' : '' }}</span>
                                    <span class="font-semibold">${{ number_format($item->price * $item->quantity, 2) }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Amount Section -->
                    <div class="space-y-3">
                        <div class="flex justify-between">
                            <span class="text-gray-700">Subtotal:</span>
                            <span class="font-semibold text-gray-900">${{ number_format($order->total_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700">Shipping:</span>
                            <span class="text-sm text-gray-600">TBD</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-700">Tax:</span>
                            <span class="text-sm text-gray-600">TBD</span>
                        </div>
                    </div>

                    <!-- Total -->
                    <div class="pt-4 border-t-2 border-gray-300">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-900">Total:</span>
                            <span class="text-2xl font-bold text-primary">${{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>

                    <!-- Order Status Timeline -->
                    <div class="pt-4 border-t border-gray-300">
                        <p class="text-sm font-semibold text-gray-700 mb-3">Order Status</p>
                        <div class="space-y-3">
                            <!-- Status Items -->
                            <div class="flex gap-3">
                                <div class="flex flex-col items-center">
                                    <div class="w-6 h-6 rounded-full {{ $order->status !== 'pending' ? 'bg-green-500' : 'bg-yellow-400' }} flex items-center justify-center text-white text-xs">
                                        <i class="fas fa-check"></i>
                                    </div>
                                    <div class="w-0.5 h-8 bg-gray-300 my-1"></div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm">Order Placed</p>
                                    <p class="text-xs text-gray-600">{{ $order->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>

                            <div class="flex gap-3">
                                <div class="flex flex-col items-center">
                                    <div class="w-6 h-6 rounded-full {{ in_array($order->status, ['processing', 'shipped', 'delivered']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white text-xs">
                                        <i class="fas fa-cogs"></i>
                                    </div>
                                    <div class="w-0.5 h-8 bg-gray-300 my-1"></div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm">Processing</p>
                                    <p class="text-xs text-gray-600">In progress</p>
                                </div>
                            </div>

                            <div class="flex gap-3">
                                <div class="flex flex-col items-center">
                                    <div class="w-6 h-6 rounded-full {{ in_array($order->status, ['shipped', 'delivered']) ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white text-xs">
                                        <i class="fas fa-truck"></i>
                                    </div>
                                    <div class="w-0.5 h-8 bg-gray-300 my-1"></div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm">Shipped</p>
                                    <p class="text-xs text-gray-600">On the way</p>
                                </div>
                            </div>

                            <div class="flex gap-3">
                                <div class="flex flex-col items-center">
                                    <div class="w-6 h-6 rounded-full {{ $order->status === 'delivered' ? 'bg-green-500' : 'bg-gray-300' }} flex items-center justify-center text-white text-xs">
                                        <i class="fas fa-check-circle"></i>
                                    </div>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm">Delivered</p>
                                    <p class="text-xs text-gray-600">Awaiting delivery</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="pt-4 border-t border-gray-300 space-y-2">
                        <a href="{{ route('orders.index') }}" class="block w-full btn btn-outline text-center">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Orders
                        </a>
                        <a href="{{ route('books.index') }}" class="block w-full btn btn-primary text-center">
                            <i class="fas fa-shopping-bag mr-2"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
