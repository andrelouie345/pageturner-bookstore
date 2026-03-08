@extends('layouts.app')
@section('title', 'Edit Order #' . $order->id . ' - PageTurner')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-light border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary">Home</a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <span class="text-primary font-medium">Admin</span>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <a href="{{ route('orders.index') }}" class="text-gray-500 hover:text-primary">Orders</a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <span class="text-primary font-medium">Edit Order #{{ $order->id }}</span>
        </div>
    </div>
</nav>

<!-- Edit Order Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Edit Order #{{ $order->id }}</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Order Form -->
            <div class="lg:col-span-2">
                <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="bg-white border border-gray-200 rounded-lg p-6">
                    @csrf
                    @method('PUT')

                    <!-- Order Status Section -->
                    <div class="mb-8 pb-8 border-b border-gray-200">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">
                            <i class="fas fa-cogs text-primary mr-3"></i> Update Status
                        </h2>

                        <div class="mb-6">
                            <label for="status" class="block text-sm font-semibold text-gray-900 mb-2">
                                Order Status <span class="text-red-500">*</span>
                            </label>
                            <select id="status" name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent" required>
                                <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>
                                    <i class="fas fa-clock"></i> Pending
                                </option>
                                <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>
                                    <i class="fas fa-cogs"></i> Processing
                                </option>
                                <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>
                                    <i class="fas fa-truck"></i> Shipped
                                </option>
                                <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>
                                    <i class="fas fa-check-circle"></i> Delivered
                                </option>
                                <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>
                                    <i class="fas fa-times-circle"></i> Cancelled
                                </option>
                            </select>
                            @error('status')
                                <p class="text-red-600 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Current Status Badge -->
                        <div class="bg-light rounded-lg p-4">
                            <p class="text-sm text-gray-600 mb-2">Current Status:</p>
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

                    <!-- Order Details Section (Read-only) -->
                    <div class="mb-8 pb-8 border-b border-gray-200">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">
                            <i class="fas fa-receipt text-primary mr-3"></i> Order Details
                        </h2>

                        <div class="grid grid-cols-2 gap-6">
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Order ID</p>
                                <p class="font-semibold text-gray-900">#{{ $order->id }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Order Date</p>
                                <p class="font-semibold text-gray-900">{{ $order->created_at->format('F d, Y \a\t g:i A') }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Customer</p>
                                <p class="font-semibold text-gray-900">{{ $order->user->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Email</p>
                                <p class="font-semibold text-gray-900">{{ $order->user->email }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Total Amount</p>
                                <p class="font-semibold text-primary text-lg">${{ number_format($order->total_amount, 2) }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-600 mb-1">Items Count</p>
                                <p class="font-semibold text-gray-900">{{ $order->items->count() }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address Section (Read-only) -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">
                            <i class="fas fa-map-marker-alt text-primary mr-3"></i> Shipping Address
                        </h2>

                        <div class="bg-light rounded-lg p-4 border border-gray-200">
                            <p class="text-gray-900 font-semibold mb-2">{{ $order->user->name }}</p>
                            <p class="text-gray-700 text-sm whitespace-pre-wrap mb-3">{{ $order->shipping_address }}</p>
                            <p class="text-gray-600 text-sm">
                                <i class="fas fa-envelope mr-2 text-primary"></i>
                                {{ $order->user->email }}
                            </p>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4">
                        <a href="{{ route('orders.index') }}" class="flex-1 btn btn-outline text-center">
                            <i class="fas fa-arrow-left mr-2"></i> Back
                        </a>
                        <button type="submit" class="flex-1 btn btn-primary">
                            <i class="fas fa-save mr-2"></i> Update Status
                        </button>
                    </div>
                </form>
            </div>

            <!-- Order Items Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-light border border-gray-200 rounded-lg p-6 sticky top-24">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">
                        <i class="fas fa-box mr-2 text-primary"></i> Items in Order
                    </h2>

                    <div class="space-y-4 max-h-96 overflow-y-auto">
                        @foreach($order->items as $item)
                            <div class="bg-white rounded p-3 border border-gray-200">
                                <p class="font-semibold text-gray-900 text-sm mb-1">{{ $item->book->title }}</p>
                                <p class="text-xs text-gray-600 mb-2">by {{ $item->book->author }}</p>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-700">
                                        Qty: <span class="font-semibold">{{ $item->quantity }}</span>
                                    </span>
                                    <span class="text-gray-700">
                                        $<span class="font-semibold">{{ number_format($item->price * $item->quantity, 2) }}</span>
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Order Total -->
                    <div class="mt-6 pt-6 border-t border-gray-300">
                        <div class="flex justify-between items-center">
                            <span class="text-lg font-bold text-gray-900">Total:</span>
                            <span class="text-2xl font-bold text-primary">${{ number_format($order->total_amount, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
