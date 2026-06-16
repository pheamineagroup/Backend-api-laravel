<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        try {

            $user = JWTAuth::parseToken()->authenticate();

            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized.'
                ], 401);
            }

            if (!$user->hasRole($roles)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Permission denied.'
                ], 403);
            }

            return $next($request);

        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Token invalid or missing.'
            ], 401);
        }
    }
}