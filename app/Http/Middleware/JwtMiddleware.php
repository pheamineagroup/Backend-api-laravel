<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use PHPOpenSourceSaver\JWTAuth\Exceptions\JWTException;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        try {

            if (!$user = JWTAuth::parseToken()->authenticate()) {

                return response()->json([
                    'success' => false,
                    'message' => 'User not found.'
                ], 401);

            }

        } catch (JWTException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Token is invalid or expired.'
            ], 401);

        }

        return $next($request);
    }
}