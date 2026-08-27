<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class HandleCors
{
    public function handle(Request $request, Closure $next): Response
    {
        $origin = $request->header('Origin');

        if (! $origin || ! $this->isAllowedOrigin($origin)) {
            if ($request->isMethod('OPTIONS')) {
                return response('', 403);
            }

            return $next($request);
        }

        $headers = [
            'Access-Control-Allow-Origin' => $origin,
            'Access-Control-Allow-Methods' => implode(', ', config('cors.allowed_methods', [])),
            'Access-Control-Allow-Headers' => implode(', ', config('cors.allowed_headers', [])),
            'Access-Control-Allow-Credentials' => config('cors.supports_credentials', true) ? 'true' : 'false',
            'Access-Control-Max-Age' => (string) config('cors.max_age', 0),
            'Vary' => 'Origin',
        ];

        if ($request->isMethod('OPTIONS')) {
            return response('', 204)->withHeaders($headers);
        }

        $response = $next($request);

        foreach ($headers as $key => $value) {
            $response->headers->set($key, $value);
        }

        return $response;
    }

    protected function isAllowedOrigin(string $origin): bool
    {
        return in_array($origin, config('cors.allowed_origins', []), true);
    }
}
