<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Order #' . $order->id) }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Order Details -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-semibold mb-4">{{ __('Order Information') }}</h3>
                            
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div>
                                    <p class="text-sm text-gray-600">{{ __('Order ID') }}</p>
                                    <p class="font-semibold">#{{ $order->id }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">{{ __('Order Date') }}</p>
                                    <p class="font-semibold">{{ $order->created_at->format('M d, Y H:i') }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">{{ __('Customer') }}</p>
                                    <p class="font-semibold">{{ $order->user->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-600">{{ __('Email') }}</p>
                                    <p class="font-semibold">{{ $order->user->email }}</p>
                                </div>
                            </div>

                            <div>
                                <p class="text-sm text-gray-600">{{ __('Shipping Address') }}</p>
                                <p class="font-semibold">{{ $order->shipping_address }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-semibold mb-4">{{ __('Order Items') }}</h3>
                            
                            <div class="overflow-x-auto">
                                <table class="min-w-full">
                                    <thead class="border-b bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">{{ __('Book') }}</th>
                                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">{{ __('Quantity') }}</th>
                                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">{{ __('Price') }}</th>
                                            <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">{{ __('Subtotal') }}</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($order->items as $item)
                                            <tr class="border-b">
                                                <td class="px-4 py-2 text-sm">{{ $item->book->title }}</td>
                                                <td class="px-4 py-2 text-sm">{{ $item->quantity }}</td>
                                                <td class="px-4 py-2 text-sm">${{ number_format($item->price, 2) }}</td>
                                                <td class="px-4 py-2 text-sm font-semibold">${{ number_format($item->quantity * $item->price, 2) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-4 text-right">
                                <p class="text-lg font-semibold">{{ __('Total') }}: ${{ number_format($order->total_amount, 2) }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status Update -->
                <div>
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 text-gray-900">
                            <h3 class="text-lg font-semibold mb-4">{{ __('Update Status') }}</h3>
                            
                            <form method="POST" action="{{ route('admin.orders.update-status', $order) }}">
                                @csrf
                                @method('PATCH')

                                <div class="mb-4">
                                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                        {{ __('Status') }}
                                    </label>
                                    <select id="status" name="status" class="w-full px-3 py-2 border border-gray-300 rounded-md">
                                        <option value="pending" @selected($order->status === 'pending')>{{ __('Pending') }}</option>
                                        <option value="processing" @selected($order->status === 'processing')>{{ __('Processing') }}</option>
                                        <option value="shipped" @selected($order->status === 'shipped')>{{ __('Shipped') }}</option>
                                        <option value="delivered" @selected($order->status === 'delivered')>{{ __('Delivered') }}</option>
                                        <option value="cancelled" @selected($order->status === 'cancelled')>{{ __('Cancelled') }}</option>
                                    </select>
                                </div>

                                <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                                    {{ __('Update Status') }}
                                </button>
                            </form>

                            <div class="mt-6 p-4 bg-gray-50 rounded">
                                <p class="text-sm text-gray-600 font-semibold mb-2">{{ __('Current Status') }}</p>
                                <p class="text-xl font-bold text-gray-900">{{ ucfirst($order->status) }}</p>
                                <p class="text-xs text-gray-500 mt-2">{{ __('Last updated') }}: {{ $order->updated_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6">
                <a href="{{ route('admin.orders.index') }}" class="text-blue-600 hover:text-blue-900">← {{ __('Back to Orders') }}</a>
            </div>
        </div>
    </div>
</x-app-layout>
