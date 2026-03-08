<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    /**
     * Show the user dashboard
     */
    public function index(): View
    {
        $user = auth()->user();

        // Recent orders
        $recentOrders = $user->orders()
            ->with('items.book')
            ->latest()
            ->limit(5)
            ->get();

        // Order statistics
        $totalOrders = $user->orders()->count();
        $totalSpent = $user->orders()->sum('total_amount');
        $totalBooks = $user->orders()->with('items')->get()->sum(function($order) {
            return $order->items->sum('quantity');
        });

        // Recent reviews
        $recentReviews = $user->reviews()
            ->with('book')
            ->latest()
            ->limit(5)
            ->get();

        // Account status
        $emailVerified = $user->hasVerifiedEmail();
        $twoFactorEnabled = $user->isTwoFactorEnabled();
        $lastLogin = $user->last_login_at;

        return view('dashboard', [
            'user' => $user,
            'recentOrders' => $recentOrders,
            'totalOrders' => $totalOrders,
            'totalSpent' => $totalSpent,
            'totalBooks' => $totalBooks,
            'recentReviews' => $recentReviews,
            'emailVerified' => $emailVerified,
            'twoFactorEnabled' => $twoFactorEnabled,
            'lastLogin' => $lastLogin,
        ]);
    }

    /**
     * Show account settings page
     */
    public function settings(): View
    {
        $user = auth()->user();
        
        return view('profile.settings', [
            'user' => $user,
            'emailVerified' => $user->hasVerifiedEmail(),
            'twoFactorEnabled' => $user->isTwoFactorEnabled(),
            'recentLogins' => $user->getRecentLogins(10),
        ]);
    }

    /**
     * Show order history
     */
    public function orders(): View
    {
        $user = auth()->user();
        $orders = $user->orders()
            ->with('items.book')
            ->latest()
            ->paginate(10);

        return view('profile.orders', ['orders' => $orders]);
    }

    /**
     * Show reviews history
     */
    public function reviews(): View
    {
        $user = auth()->user();
        $reviews = $user->reviews()
            ->with('book')
            ->latest()
            ->paginate(10);

        return view('profile.reviews', ['reviews' => $reviews]);
    }
}
