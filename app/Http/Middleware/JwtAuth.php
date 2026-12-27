<?php

namespace App\Http\Middleware;

use App\Models\User;
use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class JwtAuth
{
    public function __construct(private readonly JwtService $jwt)
    {
    }

    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return response()->json(['message' => 'Token JWT tidak ditemukan.'], 401);
        }

        try {
            $decoded = $this->jwt->decodeToken($token);
            $user = User::find($decoded->sub ?? null);
        } catch (Throwable) {
            return response()->json(['message' => 'Token JWT tidak valid atau sudah kedaluwarsa.'], 401);
        }

        if (! $user) {
            return response()->json(['message' => 'User tidak ditemukan.'], 401);
        }

        Auth::setUser($user);
        $request->setUserResolver(fn () => $user);

        return $next($request);
    }
}
