<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Order;
use App\Models\Review;
use App\Observers\BookObserver;
use App\Policies\BookPolicy;
use App\Policies\OrderPolicy;
use App\Policies\ReviewPolicy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register policies
        Gate::policy(Book::class, BookPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Review::class, ReviewPolicy::class);

        // Register admin gate
        Gate::define('isAdmin', function ($user) {
            return $user->isAdmin();
        });

        // Tiered API rate limiting
        RateLimiter::for('auth', function (Request $request) {
            return [
                Limit::perMinute(10)->by($request->ip())->response(function () {
                    return response()->json(['message' => 'Too many authentication requests, please try again later.'], 429);
                }),
                Limit::perSecond(2)->by($request->ip())->response(function () {
                    return response()->json(['message' => 'Slow down, too many auth requests in a short time.'], 429);
                }),
            ];
        });

        RateLimiter::for('public', function (Request $request) {
            return [
                Limit::perMinute(30)->by($request->ip())->response(function () {
                    return response()->json(['message' => 'Too many requests, slow down.'], 429);
                }),
                Limit::perSecond(5)->by($request->ip())->response(function () {
                    return response()->json(['message' => 'Burst rate exceeded.'], 429);
                }),
            ];
        });

        RateLimiter::for('standard', function (Request $request) {
            $key = $request->user()?->id ?? $request->ip();

            return [
                Limit::perMinute(60)->by($key)->response(function () {
                    return response()->json(['message' => 'Standard API rate limit exceeded.'], 429);
                }),
                Limit::perSecond(5)->by($key)->response(function () {
                    return response()->json(['message' => 'Burst rate exceeded for standard users.'], 429);
                }),
            ];
        });

        RateLimiter::for('premium', function (Request $request) {
            $key = $request->user()?->id ?? $request->ip();

            return [
                Limit::perMinute(300)->by($key)->response(function () {
                    return response()->json(['message' => 'Premium API rate limit exceeded.'], 429);
                }),
                Limit::perSecond(10)->by($key)->response(function () {
                    return response()->json(['message' => 'Burst rate exceeded for premium users.'], 429);
                }),
            ];
        });

        RateLimiter::for('admin', function (Request $request) {
            $key = $request->user()?->id ?? $request->ip();

            return [
                Limit::perMinute(1000)->by($key)->response(function () {
                    return response()->json(['message' => 'Admin API rate limit exceeded.'], 429);
                }),
                Limit::perSecond(20)->by($key)->response(function () {
                    return response()->json(['message' => 'Burst rate exceeded for admin operations.'], 429);
                }),
            ];
        });

        RateLimiter::for('api', function (Request $request) {
            $key = $request->user()?->id ?? $request->ip();

            if ($request->user()?->isAdmin()) {
                return [
                    Limit::perMinute(1000)->by($key)->response(function () {
                        return response()->json(['message' => 'Admin API rate limit exceeded.'], 429);
                    }),
                    Limit::perSecond(20)->by($key)->response(function () {
                        return response()->json(['message' => 'Burst rate exceeded for admin operations.'], 429);
                    }),
                ];
            }

            if ($request->user()?->role === 'premium') {
                return [
                    Limit::perMinute(300)->by($key)->response(function () {
                        return response()->json(['message' => 'Premium API rate limit exceeded.'], 429);
                    }),
                    Limit::perSecond(10)->by($key)->response(function () {
                        return response()->json(['message' => 'Burst rate exceeded for premium users.'], 429);
                    }),
                ];
            }

            if ($request->user()) {
                return [
                    Limit::perMinute(60)->by($key)->response(function () {
                        return response()->json(['message' => 'Standard API rate limit exceeded.'], 429);
                    }),
                    Limit::perSecond(5)->by($key)->response(function () {
                        return response()->json(['message' => 'Burst rate exceeded for standard users.'], 429);
                    }),
                ];
            }

            return [
                Limit::perMinute(30)->by($key)->response(function () {
                    return response()->json(['message' => 'Too many requests, slow down.'], 429);
                }),
                Limit::perSecond(5)->by($key)->response(function () {
                    return response()->json(['message' => 'Burst rate exceeded.'], 429);
                }),
            ];
        });

        Book::observe(BookObserver::class);
    }
}
