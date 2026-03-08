<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Book;
use App\Models\Order;
use App\Models\Category;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Show the admin dashboard
     */
    public function index(): View
    {
        // Total counts
        $totalUsers = User::count();
        $totalBooks = Book::count();
        $totalCategories = Category::count();
        $totalOrders = Order::count();
        $totalReviews = Review::count();

        // Revenue statistics
        $totalRevenue = Order::sum('total_amount');
        $monthlyRevenue = Order::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_amount');

        // Recent orders
        $recentOrders = Order::with('user', 'items.book')
            ->latest()
            ->limit(10)
            ->get();

        // Order status breakdown
        $ordersByStatus = Order::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->get()
            ->pluck('count', 'status');

        // Recent reviews
        $recentReviews = Review::with('user', 'book')
            ->latest()
            ->limit(5)
            ->get();

        // Top selling books
        $topBooks = Book::withCount('orderItems')
            ->orderByDesc('order_items_count')
            ->limit(5)
            ->get();

        // New users this month
        $newUsersThisMonth = User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        // Pending orders
        $pendingOrders = Order::where('status', 'pending')->count();

        return view('admin.dashboard', [
            'totalUsers' => $totalUsers,
            'totalBooks' => $totalBooks,
            'totalCategories' => $totalCategories,
            'totalOrders' => $totalOrders,
            'totalReviews' => $totalReviews,
            'totalRevenue' => $totalRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'recentOrders' => $recentOrders,
            'ordersByStatus' => $ordersByStatus,
            'recentReviews' => $recentReviews,
            'topBooks' => $topBooks,
            'newUsersThisMonth' => $newUsersThisMonth,
            'pendingOrders' => $pendingOrders,
        ]);
    }

    /**
     * Show users management page
     */
    public function users(): View
    {
        $users = User::latest()->paginate(15);
        return view('admin.users.index', ['users' => $users]);
    }

    /**
     * Show books management page
     */
    public function books(): View
    {
        $books = Book::with('category')->latest()->paginate(15);
        return view('admin.books.index', ['books' => $books]);
    }

    /**
     * Show categories management page
     */
    public function categories(): View
    {
        $categories = Category::withCount('books')->latest()->paginate(15);
        return view('admin.categories.index', ['categories' => $categories]);
    }

    /**
     * Show orders management page
     */
    public function orders(): View
    {
        $orders = Order::with('user')
            ->latest()
            ->paginate(15);
        
        return view('admin.orders.index', ['orders' => $orders]);
    }

    /**
     * Show order details
     */
    public function showOrder(Order $order): View
    {
        return view('admin.orders.show', ['order' => $order]);
    }

    /**
     * Update order status
     */
    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $oldStatus = $order->status;
        $order->update(['status' => $request->status]);

        // Send notification to customer
        $order->user->notify(new \App\Notifications\OrderStatusChangedNotification($order, $oldStatus, $request->status));

        return redirect()->back()->with('success', 'Order status updated successfully.');
    }

    /**
     * Show reviews management page
     */
    public function reviews(): View
    {
        $reviews = Review::with('user', 'book')
            ->latest()
            ->paginate(15);
        
        return view('admin.reviews.index', ['reviews' => $reviews]);
    }

    /**
     * Delete a review
     */
    public function deleteReview(Review $review)
    {
        $review->delete();
        return redirect()->back()->with('success', 'Review deleted successfully.');
    }
}
