@extends('layouts.app')
@section('title', 'Shopping Cart - PageTurner')

@section('content')
<!-- Breadcrumb -->
<nav class="bg-light border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3">
        <div class="flex items-center space-x-2 text-sm">
            <a href="{{ route('home') }}" class="text-gray-500 hover:text-primary">Home</a>
            <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
            <span class="text-primary font-medium">Shopping Cart</span>
        </div>
    </div>
</nav>

<!-- Shopping Cart Section -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Shopping Cart</h1>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-lg">
                <div class="flex">
                    <i class="fas fa-exclamation-circle text-red-600 mt-0.5 mr-3"></i>
                    <div>
                        <h3 class="font-semibold text-red-800 mb-2">Error</h3>
                        <ul class="text-sm text-red-700">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        @if(empty($cart))
            <!-- Empty Cart Message -->
            <div class="text-center py-12">
                <div class="mb-6">
                    <i class="fas fa-shopping-cart text-gray-300 text-6xl"></i>
                </div>
                <h2 class="text-2xl font-semibold text-gray-700 mb-4">Your cart is empty</h2>
                <p class="text-gray-500 mb-6">Start shopping and add some books to your cart!</p>
                <a href="{{ route('books.index') }}" class="inline-block btn btn-primary">
                    <i class="fas fa-book mr-2"></i> Continue Shopping
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- Cart Items -->
                <div class="lg:col-span-2">
                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                        <table class="w-full">
                            <thead class="bg-light border-b border-gray-200">
                                <tr>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Product</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Price</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Quantity</th>
                                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-900">Subtotal</th>
                                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-900">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach($cart as $item)
                                    <tr class="hover:bg-light transition">
                                        <!-- Product Info -->
                                        <td class="px-6 py-4">
                                            <a href="{{ route('books.show', $item['id']) }}" class="flex items-center gap-4 hover:text-primary transition">
                                                @if($item['cover_image'])
                                                    <img src="{{ asset('storage/' . $item['cover_image']) }}" alt="{{ $item['title'] }}" class="w-16 h-20 object-cover rounded border border-gray-200">
                                                @else
                                                    <div class="w-16 h-20 bg-gradient-to-br from-primary to-secondary rounded flex items-center justify-center">
                                                        <i class="fas fa-book text-white text-sm"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <p class="font-semibold text-gray-900">{{ $item['title'] }}</p>
                                                    <p class="text-sm text-gray-500">by {{ $item['author'] }}</p>
                                                </div>
                                            </a>
                                        </td>
                                        
                                        <!-- Price -->
                                        <td class="px-6 py-4">
                                            <span class="font-semibold text-gray-900">${{ number_format($item['price'], 2) }}</span>
                                        </td>
                                        
                                        <!-- Quantity -->
                                        <td class="px-6 py-4">
                                            <form action="{{ route('cart.update', $item['id']) }}" method="POST" class="inline-flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="99" class="w-16 px-2 py-1 border border-gray-300 rounded text-center" onchange="this.form.submit()">
                                            </form>
                                        </td>
                                        
                                        <!-- Subtotal -->
                                        <td class="px-6 py-4">
                                            <span class="font-semibold text-gray-900">${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                                        </td>
                                        
                                        <!-- Remove Button -->
                                        <td class="px-6 py-4 text-center">
                                            <form action="{{ route('cart.remove', $item['id']) }}" method="POST" onsubmit="return confirm('Are you sure you want to remove this item?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 transition font-medium">
                                                    <i class="fas fa-trash mr-1"></i> Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Continue Shopping Button -->
                    <div class="mt-6">
                        <a href="{{ route('books.index') }}" class="inline-flex items-center text-primary hover:text-primary-dark transition">
                            <i class="fas fa-arrow-left mr-2"></i> Continue Shopping
                        </a>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="lg:col-span-1">
                    <div class="bg-light border border-gray-200 rounded-lg p-6 sticky top-24">
                        <h2 class="text-xl font-bold text-gray-900 mb-6">Order Summary</h2>

                        <!-- Subtotal -->
                        <div class="flex justify-between mb-4 pb-4 border-b border-gray-300">
                            <span class="text-gray-700">Subtotal:</span>
                            <span class="font-semibold text-gray-900">${{ number_format($total, 2) }}</span>
                        </div>

                        <!-- Shipping (placeholder) -->
                        <div class="flex justify-between mb-4 pb-4 border-b border-gray-300">
                            <span class="text-gray-700">Shipping:</span>
                            <span class="font-semibold text-gray-900">Calculated at checkout</span>
                        </div>

                        <!-- Total -->
                        <div class="flex justify-between mb-6">
                            <span class="text-lg font-bold text-gray-900">Total:</span>
                            <span class="text-2xl font-bold text-primary">${{ number_format($total, 2) }}</span>
                        </div>

                        <!-- Checkout Button -->
                        @auth
                            <a href="{{ route('orders.create') }}" class="block w-full btn btn-primary mb-3 text-center">
                                <i class="fas fa-lock mr-2"></i> Proceed to Checkout
                            </a>
                        @else
                            <a href="{{ route('login') }}" class="block w-full btn btn-primary mb-3 text-center">
                                <i class="fas fa-sign-in-alt mr-2"></i> Login to Checkout
                            </a>
                        @endauth

                        <!-- Clear Cart Button -->
                        <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Are you sure you want to clear your entire cart?');">
                            @csrf
                            <button type="submit" class="w-full btn btn-outline">
                                <i class="fas fa-trash mr-2"></i> Clear Cart
                            </button>
                        </form>

                        <!-- Mini Product List -->
                        <div class="mt-6 pt-6 border-t border-gray-300">
                            <p class="text-sm font-semibold text-gray-700 mb-4">Items in Cart: <span class="text-primary">{{ count($cart) }}</span></p>
                            
                            <div class="space-y-2">
                                @foreach($cart as $item)
                                    <div class="flex justify-between text-sm text-gray-600">
                                        <span>{{ $item['title'] }}</span>
                                        <span>×{{ $item['quantity'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
