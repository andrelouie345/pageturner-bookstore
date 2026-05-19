<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiRequestTransformMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $response instanceof JsonResponse) {
            return $response;
        }

        $data = $response->getData(true);
        $data = $this->transformKeys($data);

        if ($request->filled('fields')) {
            $fields = array_filter(array_map('trim', explode(',', $request->query('fields'))));
            $data = $this->filterFields($data, $fields);
        }

        $response->setData($data);

        return $response;
    }

    protected function transformKeys(array $data): array
    {
        if ($this->isSequentialArray($data)) {
            return array_map(function ($item) {
                return is_array($item) ? $this->transformKeys($item) : $item;
            }, $data);
        }

        $transformed = [];

        foreach ($data as $key => $value) {
            $transformed[$this->snakeToCamel((string) $key)] = is_array($value)
                ? $this->transformKeys($value)
                : $value;
        }

        return $transformed;
    }

    protected function snakeToCamel(string $key): string
    {
        return lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $key))));
    }

    protected function isSequentialArray(array $data): bool
    {
        return array_values($data) === $data;
    }

    protected function filterFields(array $data, array $fields): array
    {
        return array_intersect_key($data, array_flip($fields));
    }
}
