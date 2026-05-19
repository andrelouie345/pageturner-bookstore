<?php
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookImportExportController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderExportController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\Auth\TwoFactorController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
// Book browsing (public)
Route::get('/books', [BookController::class, 'index'])->name('books.index');
Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
// Category browsing (public)
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
Route::get('/categories/{category}', [CategoryController::class, 'show'])->name('categories.show');

// Authentication routes
require __DIR__.'/auth.php';

// Shopping Cart Routes (public for viewing, auth required for modifying)
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{book}', [CartController::class, 'add'])->name('cart.add')->middleware('auth');
Route::patch('/cart/{book}', [CartController::class, 'update'])->name('cart.update')->middleware('auth');
Route::delete('/cart/{book}', [CartController::class, 'remove'])->name('cart.remove')->middleware('auth');
Route::post('/cart/clear', [CartController::class, 'clear'])->name('cart.clear')->middleware('auth');

// Email verification routes are handled in routes/auth.php

// Two-Factor Authentication Routes
Route::middleware('auth')->group(function () {
    // 2FA Setup and Management
    Route::prefix('two-factor')->name('two-factor.')->group(function () {
        Route::get('/setup', [TwoFactorController::class, 'setup'])->name('setup');
        Route::post('/enable', [TwoFactorController::class, 'enable'])->name('enable');
        Route::get('/confirm', [TwoFactorController::class, 'confirm'])->name('confirm');
        Route::post('/confirm', [TwoFactorController::class, 'confirmSetup'])->name('confirm.store');
        Route::delete('/', [TwoFactorController::class, 'disable'])->name('disable');
        Route::post('/resend', [TwoFactorController::class, 'resendOtp'])->name('resend');
    });
    
    // 2FA Verification (shown during login)
    Route::get('/two-factor/verify', [TwoFactorController::class, 'show'])->name('two-factor.verify');
    Route::post('/two-factor/verify', [TwoFactorController::class, 'verify'])->name('two-factor.verify.post');
    Route::post('/two-factor/backup-code', [TwoFactorController::class, 'verifyBackupCode'])->name('two-factor.backup');
});

// Authenticated routes (with email verification required)
Route::middleware(['auth', 'verified'])->group(function () {
    // User Dashboard
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/settings', [UserDashboardController::class, 'settings'])->name('dashboard.settings');
    Route::get('/dashboard/orders', [UserDashboardController::class, 'orders'])->name('dashboard.orders');
    Route::get('/dashboard/reviews', [UserDashboardController::class, 'reviews'])->name('dashboard.reviews');

    // Profile routes (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Review routes (verified users only)
    Route::post('/books/{book}/reviews', [ReviewController::class, 'store'])->name('reviews.store');
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy'])->name('reviews.destroy');

    // Order routes
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/invoice', [OrderExportController::class, 'invoice'])->name('orders.invoice');
});

// Admin-only routes
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Admin Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // User Management
    Route::get('/users', [AdminDashboardController::class, 'users'])->name('users.index');
    
    // Book Management
    Route::get('/books', [AdminDashboardController::class, 'books'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'create'])->name('books.create');
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
    Route::get('/books/import/template', [BookImportExportController::class, 'downloadTemplate'])->name('books.import.template');
    Route::post('/books/import', [BookImportExportController::class, 'import'])->name('books.import');
    Route::get('/books/export', [BookImportExportController::class, 'export'])->name('books.export');
    Route::get('/books/export/download/{filename}', [BookImportExportController::class, 'downloadQueuedExport'])->name('books.export.download');
    
    // Category Management
    Route::get('/categories', [AdminDashboardController::class, 'categories'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
    
    // Order Management
    Route::get('/orders', [AdminDashboardController::class, 'orders'])->name('orders.index');
    Route::get('/orders/{order}', [AdminDashboardController::class, 'showOrder'])->name('orders.show');
    Route::patch('/orders/{order}/status', [AdminDashboardController::class, 'updateOrderStatus'])->name('orders.update-status');
    Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::get('/orders/export', [OrderExportController::class, 'export'])->name('orders.export');

    // Review Management
    Route::get('/reviews', [AdminDashboardController::class, 'reviews'])->name('reviews.index');
    Route::delete('/reviews/{review}', [AdminDashboardController::class, 'deleteReview'])->name('reviews.destroy');

    // Audit Log and Backup Monitoring
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.logs.index');
    Route::get('/audit-logs/export', [AuditLogController::class, 'export'])->name('audit.logs.export');
    Route::get('/backups', [BackupController::class, 'index'])->name('backups.index');
    Route::post('/backups/run', [BackupController::class, 'run'])->name('backups.run');
});
