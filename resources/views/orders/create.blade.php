@extends('layouts.app')
@section('title', 'Checkout - PageTurner')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-light border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary">Home</a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <a href="{{ route('cart.index') }}" class="text-gray-500 hover:text-primary">Cart</a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <span class="text-primary font-medium">Checkout</span>
        </div>
    </div>
</nav>

<!-- Checkout Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Checkout Form -->
            <div class="lg:col-span-2">
                <form action="{{ route('orders.store') }}" method="POST" class="bg-white border border-gray-200 rounded-lg p-6">
                    @csrf

                    <!-- Shipping Address Section -->
                    <div class="mb-8 pb-8 border-b border-gray-200">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">
                            <i class="fas fa-map-marker-alt text-primary mr-3"></i> Shipping Address
                        </h2>

                        <div class="mb-6">
                            <label for="shipping_address" class="block text-sm font-semibold text-gray-900 mb-2">
                                Full Shipping Address <span class="text-red-500">*</span>
                            </label>
                            <textarea 
                                id="shipping_address" 
                                name="shipping_address" 
                                rows="4"
                                placeholder="Enter your complete shipping address (street, city, state, ZIP code, country)"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary focus:border-transparent resize-none @error('shipping_address') border-red-500 @enderror"
                                required
                            >{{ old('shipping_address', '') }}</textarea>
                            @error('shipping_address')
                                <p class="text-red-600 text-sm mt-2"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- User Info Display -->
                        <div class="bg-light rounded-lg p-4 space-y-2">
                            <p class="text-sm text-gray-600">
                                <span class="font-semibold">Name:</span> {{ $user->name }}
                            </p>
                            <p class="text-sm text-gray-600">
                                <span class="font-semibold">Email:</span> {{ $user->email }}
                            </p>
                        </div>
                    </div>

                    <!-- Order Review Section -->
                    <div class="mb-8">
                        <h2 class="text-2xl font-bold text-gray-900 mb-6">
                            <i class="fas fa-list text-primary mr-3"></i> Order Review
                        </h2>

                        <div class="space-y-4 max-h-96 overflow-y-auto border border-gray-200 rounded-lg p-4">
                            @foreach($cart as $item)
                                <div class="flex justify-between items-start pb-4 border-b border-gray-100 last:border-0">
                                    <div class="flex gap-4 flex-1">
                                        @if($item['cover_image'])
                                            <img src="{{ asset('storage/' . $item['cover_image']) }}" alt="{{ $item['title'] }}" class="w-12 h-16 object-cover rounded border border-gray-200">
                                        @else
                                            <div class="w-12 h-16 bg-gradient-to-br from-primary to-secondary rounded flex items-center justify-center">
                                                <i class="fas fa-book text-white text-xs"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <p class="font-semibold text-gray-900">{{ $item['title'] }}</p>
                                            <p class="text-sm text-gray-500">by {{ $item['author'] }}</p>
                                            <p class="text-sm text-gray-600 mt-1">Qty: <span class="font-semibold">{{ $item['quantity'] }}</span></p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="font-semibold text-gray-900">${{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                                        <p class="text-sm text-gray-500">${{ number_format($item['price'], 2) }} each</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="mb-6">
                        <label class="flex items-start gap-3">
                            <input type="checkbox" name="terms" value="1" class="mt-1" required>
                            <span class="text-sm text-gray-700">
                                I agree to the <a href="#" class="text-primary hover:underline">Terms and Conditions</a> and <a href="#" class="text-primary hover:underline">Privacy Policy</a>
                            </span>
                        </label>
                    </div>

                    <!-- Place Order Button -->
                    <div class="flex gap-4">
                        <a href="{{ route('cart.index') }}" class="flex-1 btn btn-outline text-center">
                            <i class="fas fa-arrow-left mr-2"></i> Back to Cart
                        </a>
                        <button type="submit" class="flex-1 btn btn-primary">
                            <i class="fas fa-check mr-2"></i> Place Order
                        </button>
                    </div>
                </form>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="lg:col-span-1">
                <div class="bg-light border border-gray-200 rounded-lg p-6 sticky top-24">
                    <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>

                    <!-- Items Count -->
                    <div class="flex justify-between mb-4 pb-4 border-b border-gray-300">
                        <span class="text-gray-700">Items:</span>
                        <span class="font-semibold text-gray-900">{{ count($cart) }}</span>
                    </div>

                    <!-- Item Prices List -->
                    <div class="mb-4 pb-4 border-b border-gray-300 max-h-48 overflow-y-auto">
                        @foreach($cart as $item)
                            <div class="flex justify-between text-sm text-gray-600 mb-2">
                                <span>{{ $item['title'] }} ×{{ $item['quantity'] }}</span>
                                <span class="font-semibold">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Subtotal -->
                    <div class="flex justify-between mb-3">
                        <span class="text-gray-700">Subtotal:</span>
                        <span class="font-semibold text-gray-900">${{ number_format($total, 2) }}</span>
                    </div>

                    <!-- Shipping (placeholder) -->
                    <div class="flex justify-between mb-4 pb-4 border-b border-gray-300">
                        <span class="text-gray-700">Shipping:</span>
                        <span class="text-sm text-gray-600">Calculated at checkout</span>
                    </div>

                    <!-- Tax (placeholder) -->
                    <div class="flex justify-between mb-4 pb-4 border-b border-gray-300">
                        <span class="text-gray-700">Tax:</span>
                        <span class="text-sm text-gray-600">Will be added</span>
                    </div>

                    <!-- Total -->
                    <div class="flex justify-between items-center">
                        <span class="text-lg font-bold text-gray-900">Total:</span>
                        <span class="text-3xl font-bold text-primary">${{ number_format($total, 2) }}</span>
                    </div>

                    <!-- Security Badge -->
                    <div class="mt-6 p-4 bg-green-50 rounded-lg border border-green-200">
                        <p class="text-sm text-green-800">
                            <i class="fas fa-lock text-green-600 mr-2"></i>
                            <span class="font-semibold">Secure Checkout</span><br>
                            Your information is encrypted and secure
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
