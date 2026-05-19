<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Database\Eloquent\Model;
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
        if (! in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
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
                $model = $this->getRouteModel($request);
                $oldValues = $this->getOldValues($request, $model);
                $newValues = $this->getNewValues($request, $model);
                $metadata = $this->getMetadata($request);
                $checksum = hash('sha256', json_encode([
                    'user_id' => $request->user()->id,
                    'event' => $this->getEvent($request),
                    'model_type' => $this->getModelType($request),
                    'model_id' => $this->getModelId($request),
                    'old_values' => $oldValues,
                    'new_values' => $newValues,
                    'metadata' => $metadata,
                ]));

                AuditLog::create([
                    'user_id' => $request->user()->id,
                    'action' => $request->method(),
                    'event' => $this->getEvent($request),
                    'model_type' => $this->getModelType($request),
                    'model_id' => $this->getModelId($request),
                    'auditable_type' => $this->getModelType($request),
                    'auditable_id' => $this->getModelId($request),
                    'changes' => $this->getChanges($request),
                    'old_values' => $oldValues,
                    'new_values' => $newValues,
                    'metadata' => $metadata,
                    'ip_address' => $request->ip(),
                    'description' => $this->getDescription($request),
                    'checksum' => $checksum,
                ]);
            } catch (\Exception $e) {
                // Silently fail to prevent breaking the request
            }
        }

        return $response;
    }

    protected function getRouteModel(Request $request): ?Model
    {
        foreach ($request->route()->parameters() as $parameter) {
            if ($parameter instanceof Model) {
                return $parameter;
            }
        }

        return null;
    }

    protected function getEvent(Request $request): string
    {
        return match ($request->method()) {
            'POST' => 'created',
            'PUT', 'PATCH' => 'updated',
            'DELETE' => 'deleted',
            default => 'modified',
        };
    }

    protected function getModelType(Request $request): ?string
    {
        $model = $this->getRouteModel($request);

        if ($model) {
            return class_basename($model);
        }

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

    protected function getModelId(Request $request): ?int
    {
        $model = $this->getRouteModel($request);

        if ($model) {
            return (int) $model->getKey();
        }

        $params = $request->route()->parameters();

        foreach (['book', 'category', 'order', 'review', 'id'] as $param) {
            if (isset($params[$param])) {
                return (int) $params[$param];
            }
        }

        return null;
    }

    protected function getOldValues(Request $request, ?Model $model): ?array
    {
        if ($model && in_array($request->method(), ['PUT', 'PATCH', 'DELETE'])) {
            return $model->getOriginal();
        }

        return null;
    }

    protected function getNewValues(Request $request, ?Model $model): ?array
    {
        if ($model && in_array($request->method(), ['PUT', 'PATCH'])) {
            return $this->redactValues($model->getAttributes());
        }

        return $this->redactValues($request->except(['_token', '_method', 'password', 'password_confirmation']));
    }

    protected function getChanges(Request $request): string
    {
        $changes = $this->redactValues($request->except(['_token', '_method', 'password', 'password_confirmation']));
        return json_encode($changes);
    }

    protected function getSensitiveFields(): array
    {
        return [
            'password',
            'password_confirmation',
            'remember_token',
            'api_token',
            'token',
            'credit_card',
            'card_number',
            'cvv',
            'ssn',
            'bank_account',
            'routing_number',
        ];
    }

    protected function redactValues(array $data): array
    {
        foreach ($data as $key => $value) {
            if (in_array($key, $this->getSensitiveFields(), true)) {
                $data[$key] = '[REDACTED]';
            } elseif (is_array($value)) {
                $data[$key] = $this->redactValues($value);
            }
        }

        return $data;
    }

    protected function getMetadata(Request $request): array
    {
        return [
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'route_name' => $request->route()->getName(),
            'query' => $request->query(),
        ];
    }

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
