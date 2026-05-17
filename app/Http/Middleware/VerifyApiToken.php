<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyApiToken
{
    // Ejecuta: php artisan make:middleware AuthenticateApiToken

    // En app/Http/Middleware/AuthenticateApiToken.php
    public function handle($request, Closure $next)
    {
        $apiToken = config('services.crm.api_token');

        if ($request->header('X-API-TOKEN') !== $apiToken) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $next($request);
    }
}
