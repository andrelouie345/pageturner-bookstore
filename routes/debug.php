<?php

use Illuminate\Support\Facades\Route;
use App\Models\User;
use Illuminate\Support\Facades\URL;

// Debug route for email verification - REMOVE IN PRODUCTION
Route::get('/debug/verify-email/{user_id}', function($user_id) {
    $user = User::find($user_id);
    
    if (!$user) {
        return 'User not found';
    }
    
    // Generate verification URL
    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        ['id' => $user->id, 'hash' => sha1($user->getEmailForVerification())]
    );
    
    return [
        'user' => $user->email,
        'verification_url' => $verificationUrl,
        'direct_link' => '<a href="' . $verificationUrl . '">Click here to verify email</a>'
    ];
});

// Debug route to list all users
Route::get('/debug/users', function() {
    $users = User::all(['id', 'name', 'email', 'email_verified_at', 'role']);
    return $users;
});

// Create admin account
Route::get('/debug/create-admin/{email}/{name}', function($email, $name) {
    // Check if user already exists
    $existingUser = User::where('email', $email)->first();
    if ($existingUser) {
        // Update existing user to admin
        $existingUser->role = 'admin';
        $existingUser->email_verified_at = now();
        $existingUser->save();
        
        return [
            'message' => 'Existing user updated to admin role',
            'email' => $existingUser->email,
            'name' => $existingUser->name,
            'role' => $existingUser->role,
            'login_url' => 'http://127.0.0.1:8000/login'
        ];
    }
    
    // Create new admin user
    $admin = User::create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make('admin123'),
        'role' => 'admin',
        'email_verified_at' => now()
    ]);
    
    return [
        'message' => 'Admin account created successfully',
        'email' => $admin->email,
        'name' => $admin->name,
        'password' => 'admin123',
        'role' => $admin->role,
        'login_url' => 'http://127.0.0.1:8000/login'
    ];
});

// Check current user and admin status
Route::get('/debug/check-admin', function() {
    if (!auth()->check()) {
        return [
            'logged_in' => false,
            'message' => 'You are not logged in. Please login first.',
            'login_url' => 'http://127.0.0.1:8000/login'
        ];
    }
    
    $user = auth()->user();
    
    return [
        'logged_in' => true,
        'user_id' => $user->id,
        'name' => $user->name,
        'email' => $user->email,
        'role' => $user->role,
        'is_admin' => $user->isAdmin(),
        'email_verified' => $user->hasVerifiedEmail(),
        'admin_dashboard_url' => $user->isAdmin() ? 'http://127.0.0.1:8000/admin' : 'Access denied - not admin'
    ];
});

// Test 2FA email sending
Route::get('/debug/test-2fa-email', function() {
    if (!auth()->check()) {
        return 'Please login first. <a href="/login">Login here</a>';
    }
    
    $user = auth()->user();
    
    try {
        // Generate OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Store OTP in session (simulate 2FA setup)
        session(['two_factor_otp' => $otp, 'two_factor_setup' => true]);
        
        // Send email directly (not queued)
        \Illuminate\Support\Facades\Mail::raw(
            "Your PageTurner 2FA verification code is: {$otp}\n\nThis code will expire in 10 minutes.", 
            function($message) use ($user) {
                $message->to($user->email)
                    ->subject('PageTurner - Two-Factor Authentication Code')
                    ->from('andrelouie34@gmail.com', 'PageTurner Bookstore');
            }
        );
        
        return [
            'success' => true,
            'message' => '2FA code sent successfully!',
            'email' => $user->email,
            'otp_for_testing' => $otp, // Remove in production!
            'next_step' => 'Go to /two-factor/confirm to enter the code'
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Failed to send 2FA email: ' . $e->getMessage(),
            'troubleshooting' => [
                'Check MAIL_MAILER in .env',
                'Verify Gmail App Password',
                'Ensure queue worker is running'
            ]
        ];
    }
});

// Test email configuration
Route::get('/debug/test-email-config', function() {
    $config = [
        'MAIL_MAILER' => config('mail.default'),
        'MAIL_HOST' => config('mail.mailers.smtp.host'),
        'MAIL_PORT' => config('mail.mailers.smtp.port'),
        'MAIL_USERNAME' => config('mail.mailers.smtp.username'),
        'MAIL_ENCRYPTION' => config('mail.mailers.smtp.encryption'),
        'FROM_ADDRESS' => config('mail.from.address'),
        'QUEUE_CONNECTION' => config('queue.default'),
    ];
    
    try {
        // Test basic email sending
        \Illuminate\Support\Facades\Mail::raw(
            'Email configuration test successful!', 
            function($message) {
                $message->to('andrelouie34@gmail.com')
                    ->subject('PageTurner - Email Config Test')
                    ->from('andrelouie34@gmail.com', 'PageTurner Bookstore');
            }
        );
        
        return [
            'config' => $config,
            'test_result' => 'SUCCESS - Email sent successfully!',
            'timestamp' => now()->toDateTimeString()
        ];
    } catch (\Exception $e) {
        return [
            'config' => $config,
            'test_result' => 'FAILED - ' . $e->getMessage(),
            'timestamp' => now()->toDateTimeString()
        ];
    }
});

// Create sample orders for testing
Route::get('/debug/create-sample-orders', function() {
    if (!auth()->check() || !auth()->user()->isAdmin()) {
        return 'Access denied. Admin only.';
    }
    
    $user = auth()->user();
    $orders = [];
    
    // Create sample orders
    for ($i = 1; $i <= 5; $i++) {
        $order = \App\Models\Order::create([
            'user_id' => $user->id,
            'total_amount' => rand(20, 200),
            'status' => ['pending', 'processing', 'shipped', 'delivered'][array_rand(['pending', 'processing', 'shipped', 'delivered'])],
            'shipping_address' => 'Sample Address ' . $i,
            'created_at' => now()->subDays(rand(0, 30)),
        ]);
        
        $orders[] = $order;
    }
    
    return [
        'message' => 'Sample orders created successfully',
        'orders_count' => count($orders),
        'admin_dashboard_url' => 'http://127.0.0.1:8000/admin'
    ];
});

// Test admin dashboard data
Route::get('/debug/admin-dashboard-data', function() {
    if (!auth()->check() || !auth()->user()->isAdmin()) {
        return 'Access denied. Admin only.';
    }
    
    // Test the same data as AdminDashboardController
    $totalUsers = \App\Models\User::count();
    $totalBooks = \App\Models\Book::count();
    $totalCategories = \App\Models\Category::count();
    $totalOrders = \App\Models\Order::count();
    $totalReviews = \App\Models\Review::count();
    
    $totalRevenue = \App\Models\Order::sum('total_amount');
    $monthlyRevenue = \App\Models\Order::whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->sum('total_amount');
    
    $newUsersThisMonth = \App\Models\User::whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->count();
    
    $pendingOrders = \App\Models\Order::where('status', 'pending')->count();
    
    return [
        'statistics' => [
            'totalUsers' => $totalUsers,
            'totalBooks' => $totalBooks,
            'totalCategories' => $totalCategories,
            'totalOrders' => $totalOrders,
            'totalReviews' => $totalReviews,
            'totalRevenue' => $totalRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'newUsersThisMonth' => $newUsersThisMonth,
            'pendingOrders' => $pendingOrders,
        ],
        'message' => 'Dashboard data loaded successfully',
        'admin_dashboard_url' => 'http://127.0.0.1:8000/admin'
    ];
});

// Test admin access
Route::get('/debug/test-admin-access', function() {
    if (!auth()->check()) {
        return 'Not logged in. <a href="/login">Login here</a>';
    }
    
    if (!auth()->user()->isAdmin()) {
        return 'Not admin user. Current role: ' . auth()->user()->role . 
               '<br><a href="/debug/create-admin/' . auth()->user()->email . '/' . auth()->user()->name . '">Make me admin</a>';
    }
    
    return '✅ Admin access confirmed! <a href="/admin">Go to admin dashboard</a>';
});

// Quick create default admin
Route::get('/debug/create-default-admin', function() {
    return redirect('/debug/create-admin/admin@pageturner.com/Admin User');
});

// Reset admin password
Route::get('/debug/reset-admin-password', function() {
    $admin = User::where('email', 'admin@pageturner.com')->first();
    
    if (!$admin) {
        return 'Admin user not found. Use /debug/create-admin to create one.';
    }
    
    $newPassword = 'admin123';
    $admin->password = Hash::make($newPassword);
    $admin->save();
    
    return [
        'message' => 'Admin password reset successfully',
        'email' => $admin->email,
        'new_password' => $newPassword,
        'login_url' => 'http://127.0.0.1:8000/login'
    ];
});

// Test email sending
Route::get('/debug/test-email/{email}', function($email) {
    try {
        Mail::raw('This is a test email from PageTurner to verify email sending is working!', function($message) use ($email) {
            $message->to($email)
                    ->subject('PageTurner Email Test')
                    ->from('andrelouie34@gmail.com', 'PageTurner Bookstore');
        });
        
        return [
            'success' => true,
            'message' => 'Test email sent successfully to: ' . $email,
            'timestamp' => now()->toDateTimeString()
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Failed to send email: ' . $e->getMessage(),
            'timestamp' => now()->toDateTimeString()
        ];
    }
});

// Test verification email
Route::get('/debug/test-verification-email/{email}', function($email) {
    $user = User::where('email', $email)->first();
    
    if (!$user) {
        return 'User not found: ' . $email;
    }
    
    try {
        $user->sendEmailVerificationNotification();
        
        return [
            'success' => true,
            'message' => 'Verification email sent to: ' . $email,
            'user_id' => $user->id,
            'timestamp' => now()->toDateTimeString()
        ];
    } catch (\Exception $e) {
        return [
            'success' => false,
            'message' => 'Failed to send verification email: ' . $e->getMessage(),
            'timestamp' => now()->toDateTimeString()
        ];
    }
});
