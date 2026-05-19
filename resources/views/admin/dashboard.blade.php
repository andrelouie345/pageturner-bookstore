@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">Admin Dashboard</h1>
            <p class="text-gray-600 mt-2">Manage your bookstore from here</p>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-600 text-sm font-medium">Total Users</div>
                    <div class="text-3xl font-bold text-gray-900 mt-2">{{ $totalUsers }}</div>
                    <div class="text-green-600 text-sm mt-2">+{{ $newUsersThisMonth }} this month</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-600 text-sm font-medium">Total Books</div>
                    <div class="text-3xl font-bold text-gray-900 mt-2">{{ $totalBooks }}</div>
                    <div class="text-gray-500 text-sm mt-2">{{ $totalCategories }} categories</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-600 text-sm font-medium">Total Orders</div>
                    <div class="text-3xl font-bold text-gray-900 mt-2">{{ $totalOrders }}</div>
                    <div class="text-orange-600 text-sm mt-2">{{ $pendingOrders }} pending</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-600 text-sm font-medium">Total Revenue</div>
                    <div class="text-3xl font-bold text-gray-900 mt-2">${{ number_format($totalRevenue, 2) }}</div>
                    <div class="text-green-600 text-sm mt-2">${{ number_format($monthlyRevenue, 2) }} this month</div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <div class="text-gray-600 text-sm font-medium">Total Reviews</div>
                    <div class="text-3xl font-bold text-gray-900 mt-2">{{ $totalReviews }}</div>
                    <div class="text-gray-500 text-sm mt-2">Customer feedback</div>
                </div>
            </div>

            <!-- Order Status Breakdown -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">{{ __('Order Status') }}</h3>
                    <div class="space-y-3">
                        @foreach(['pending' => 'Pending', 'processing' => 'Processing', 'shipped' => 'Shipped', 'delivered' => 'Delivered', 'cancelled' => 'Cancelled'] as $status => $label)
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">{{ $label }}</span>
                                <span class="font-semibold">{{ $ordersByStatus->get($status, 0) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">{{ __('Top Selling Books') }}</h3>
                    <div class="space-y-3">
                        @forelse($topBooks as $book)
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600 truncate">{{ $book->title }}</span>
                                <span class="font-semibold">{{ $book->order_items_count }} sold</span>
                            </div>
                        @empty
                            <p class="text-gray-500">No orders yet</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-8">
                <h3 class="text-lg font-semibold mb-4">{{ __('Recent Orders') }}</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead class="border-b">
                            <tr>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Order #</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Customer</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Total</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Status</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Date</th>
                                <th class="px-4 py-2 text-left text-sm font-semibold text-gray-600">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentOrders as $order)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="px-4 py-2 text-sm">#{{ $order->id }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $order->user->name }}</td>
                                    <td class="px-4 py-2 text-sm font-semibold">${{ number_format($order->total_amount, 2) }}</td>
                                    <td class="px-4 py-2 text-sm">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                            @elseif($order->status === 'shipped') bg-purple-100 text-purple-800
                                            @elseif($order->status === 'delivered') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800
                                            @endif
                                        ">{{ ucfirst($order->status) }}</span>
                                    </td>
                                    <td class="px-4 py-2 text-sm">{{ $order->created_at->format('M d, Y') }}</td>
                                    <td class="px-4 py-2 text-sm">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-blue-600 hover:text-blue-900">View</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-2 text-center text-gray-500">No orders yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Recent Reviews -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">{{ __('Recent Reviews') }}</h3>
                <div class="space-y-4">
                    @forelse($recentReviews as $review)
                        <div class="border-b pb-4 last:border-b-0">
                            <div class="flex justify-between items-start">
                                <div>
                                    <p class="font-semibold text-gray-900">{{ $review->book->title }}</p>
                                    <p class="text-sm text-gray-600">{{ __('by') }} {{ $review->user->name }}</p>
                                    <p class="text-sm text-yellow-600 mt-1">{{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}</p>
                                    <p class="text-sm text-gray-700 mt-2">{{ $review->comment }}</p>
                                </div>
                                <a href="{{ route('admin.reviews.destroy', $review) }}" class="text-red-600 hover:text-red-900 text-sm">Delete</a>
                            </div>
                        </div>
                    @empty
                        <p class="text-gray-500">No reviews yet</p>
                    @endforelse
                </div>
            </div>

            <!-- Quick Actions with Real Functionality -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Quick Actions</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <a href="{{ route('admin.books.create') }}" class="bg-green-50 p-4 rounded-lg text-center hover:bg-green-100 transition-colors">
                        <i class="fas fa-plus-circle text-green-600 text-2xl mb-2"></i>
                        <div class="text-green-600 font-semibold">Add New Book</div>
                    </a>
                    <a href="{{ route('admin.books.index') }}" class="bg-indigo-50 p-4 rounded-lg text-center hover:bg-indigo-100 transition-colors">
                        <i class="fas fa-file-export text-indigo-600 text-2xl mb-2"></i>
                        <div class="text-indigo-600 font-semibold">Manage / Export Books</div>
                    </a>
                    <a href="{{ route('admin.categories.create') }}" class="bg-orange-50 p-4 rounded-lg text-center hover:bg-orange-100 transition-colors">
                        <i class="fas fa-folder-plus text-orange-600 text-2xl mb-2"></i>
                        <div class="text-orange-600 font-semibold">Add Category</div>
                    </a>
                    <button onclick="refreshDashboard()" class="bg-blue-50 p-4 rounded-lg text-center hover:bg-blue-100 transition-colors">
                        <i class="fas fa-sync-alt text-blue-600 text-2xl mb-2"></i>
                        <div class="text-blue-600 font-semibold">Refresh Data</div>
                    </button>
                    <a href="{{ route('admin.orders.index') }}" class="bg-purple-50 p-4 rounded-lg text-center hover:bg-purple-100 transition-colors">
                        <i class="fas fa-shopping-cart text-purple-600 text-2xl mb-2"></i>
                        <div class="text-purple-600 font-semibold">View Orders</div>
                    </a>
                </div>
            </div>

            <!-- Order Status Update Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-semibold mb-4">Recent Orders - Quick Status Update</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Order ID</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Total</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Quick Action</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($recentOrders as $order)
                                <tr id="order-{{ $order->id }}">
                                    <td class="px-4 py-2 text-sm font-medium">#{{ $order->id }}</td>
                                    <td class="px-4 py-2 text-sm">{{ $order->user->name }}</td>
                                    <td class="px-4 py-2 text-sm">${{ number_format($order->total_amount, 2) }}</td>
                                    <td class="px-4 py-2 text-sm">
                                        <span id="status-{{ $order->id }}" class="px-2 py-1 text-xs rounded-full
                                            @if($order->status === 'pending') bg-yellow-100 text-yellow-800
                                            @elseif($order->status === 'processing') bg-blue-100 text-blue-800
                                            @elseif($order->status === 'shipped') bg-purple-100 text-purple-800
                                            @elseif($order->status === 'delivered') bg-green-100 text-green-800
                                            @else bg-red-100 text-red-800
                                            @endif
                                        ">{{ ucfirst($order->status) }}</span>
                                    </td>
                                    <td class="px-4 py-2 text-sm">
                                        <select onchange="updateOrderStatus({{ $order->id }}, this.value)" class="text-sm border rounded px-2 py-1">
                                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
                                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
                                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
                                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                                        </select>
                                    </td>
                                    <td class="px-4 py-2 text-sm">{{ $order->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-2 text-center text-gray-500">No orders yet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
// Update order status via AJAX
function updateOrderStatus(orderId, newStatus) {
    fetch(`/admin/orders/${orderId}/status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
            status: newStatus
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Update the status badge
            const statusElement = document.getElementById(`status-${orderId}`);
            statusElement.textContent = data.status.charAt(0).toUpperCase() + data.status.slice(1);
            
            // Update the badge color
            statusElement.className = 'px-2 py-1 text-xs rounded-full';
            switch(data.status) {
                case 'pending':
                    statusElement.classList.add('bg-yellow-100', 'text-yellow-800');
                    break;
                case 'processing':
                    statusElement.classList.add('bg-blue-100', 'text-blue-800');
                    break;
                case 'shipped':
                    statusElement.classList.add('bg-purple-100', 'text-purple-800');
                    break;
                case 'delivered':
                    statusElement.classList.add('bg-green-100', 'text-green-800');
                    break;
                case 'cancelled':
                    statusElement.classList.add('bg-red-100', 'text-red-800');
                    break;
            }
            
            // Show success message
            showNotification('Order status updated successfully!', 'success');
            
            // Refresh dashboard data after 2 seconds
            setTimeout(() => refreshDashboard(), 2000);
        } else {
            showNotification('Failed to update order status', 'error');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showNotification('An error occurred while updating order status', 'error');
    });
}

// Refresh dashboard data
function refreshDashboard() {
    showNotification('Refreshing dashboard...', 'info');
    setTimeout(() => {
        window.location.reload();
    }, 1000);
}

// Show notification
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg z-50 transform transition-all duration-300 translate-x-full`;
    
    switch(type) {
        case 'success':
            notification.classList.add('bg-green-500', 'text-white');
            break;
        case 'error':
            notification.classList.add('bg-red-500', 'text-white');
            break;
        case 'info':
            notification.classList.add('bg-blue-500', 'text-white');
            break;
    }
    
    notification.textContent = message;
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.remove('translate-x-full');
    }, 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.classList.add('translate-x-full');
        setTimeout(() => {
            document.body.removeChild(notification);
        }, 300);
    }, 3000);
}

// Auto-refresh dashboard every 30 seconds
setInterval(() => {
    refreshDashboard();
}, 30000);

// Add keyboard shortcuts
document.addEventListener('keydown', function(e) {
    // Ctrl/Cmd + R to refresh dashboard
    if ((e.ctrlKey || e.metaKey) && e.key === 'r') {
        e.preventDefault();
        refreshDashboard();
    }
    // Ctrl/Cmd + N to add new book
    if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
        e.preventDefault();
        window.location.href = '/admin/books/create';
    }
});
</script>
@endpush
