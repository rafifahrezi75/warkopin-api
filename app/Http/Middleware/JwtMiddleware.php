<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class JwtMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        try {
            // Coba mendapatkan token dari request
            $token = JWTAuth::getToken();

            // Jika token tidak ada
            if (!$token) {
                return response()->json(['error' => 'Token not provided'], 401);
            }

            // Coba memeriksa dan mendapatkan user dari token
            $user = JWTAuth::parseToken()->authenticate();

            // Set user di request agar dapat diakses dalam controller
            $request->merge(['user' => $user]);

        } catch (JWTException $e) {
            // Tangani jika terdapat kesalahan pada JWT
            return response()->json(['error' => 'Invalid token'], 401);
        }

        // Lanjutkan ke request selanjutnya
        return $next($request);
    }
}