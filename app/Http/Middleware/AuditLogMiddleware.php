<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\AuditLog;

class AuditLogMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log for state-changing requests (POST, PUT, PATCH, DELETE)
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return $response;
        }

        // Only log for authenticated users
        if ($request->user() === null) {
            return $response;
        }

        // Skip audit logging for certain routes (like 2FA, password changes)
        if ($request->routeIs('password.*', 'two-factor.*')) {
            return $response;
        }

        // Log successful requests
        if ($response->status() < 400) {
            try {
                AuditLog::create([
                    'user_id' => $request->user()->id,
                    'action' => $request->method(),
                    'model_type' => $this->getModelType($request),
                    'model_id' => $this->getModelId($request),
                    'changes' => $this->getChanges($request),
                    'ip_address' => $request->ip(),
                    'description' => $this->getDescription($request),
                ]);
            } catch (\Exception $e) {
                // Silently fail to prevent breaking the request
            }
        }

        return $response;
    }

    /**
     * Get the model type from the route
     */
    protected function getModelType(Request $request): ?string
    {
        $routeName = $request->route()->getName() ?? '';
        
        if (str_contains($routeName, 'book')) {
            return 'Book';
        } elseif (str_contains($routeName, 'category')) {
            return 'Category';
        } elseif (str_contains($routeName, 'order')) {
            return 'Order';
        } elseif (str_contains($routeName, 'review')) {
            return 'Review';
        }

        return null;
    }

    /**
     * Get the model ID from the route parameters
     */
    protected function getModelId(Request $request): ?int
    {
        $params = $request->route()->parameters();

        // Try common parameter names
        foreach (['book', 'category', 'order', 'review', 'id'] as $param) {
            if (isset($params[$param])) {
                return (int) $params[$param];
            }
        }

        return null;
    }

    /**
     * Get changes from request
     */
    protected function getChanges(Request $request): string
    {
        $changes = $request->except(['_token', '_method', 'password', 'password_confirmation']);
        return json_encode($changes);
    }

    /**
     * Get human-readable description
     */
    protected function getDescription(Request $request): string
    {
        $method = $request->method();
        $route = $request->route()->getName() ?? 'unknown';

        return match ($method) {
            'POST' => "Created new {$route}",
            'PUT', 'PATCH' => "Updated {$route}",
            'DELETE' => "Deleted {$route}",
            default => "Modified {$route}",
        };
    }
}
