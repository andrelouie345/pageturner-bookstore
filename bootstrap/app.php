<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminRoleMiddleware::class,
            'verified' => \App\Http\Middleware\VerifyEmailMiddleware::class,
            'two-factor' => \App\Http\Middleware\TwoFactorChallenge::class,
            'audit' => \App\Http\Middleware\AuditLogMiddleware::class,
            'api.transform' => \App\Http\Middleware\ApiRequestTransformMiddleware::class,
        ]);

        // Apply audit logging middleware to all web requests
        $middleware->append(\App\Http\Middleware\AuditLogMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
