<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private readonly JwtService $jwt)
    {
    }

    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'login' => ['nullable', 'string'],
            'email' => ['nullable', 'string'],
            'username' => ['nullable', 'string'],
            'password' => ['required', 'string'],
        ]);

        $identifier = $request->input('login')
            ?? $request->input('email')
            ?? $request->input('username');

        if (! $identifier) {
            return response()->json([
                'message' => 'Email atau username wajib diisi.',
            ], 422);
        }

        $user = User::where('email', $identifier)
            ->orWhere('username', $identifier)
            ->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return response()->json([
                'message' => 'Kredensial tidak valid.',
            ], 401);
        }

        return $this->tokenResponse($user);
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'user',
        ]);

        return $this->tokenResponse($user, 201);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user(),
        ]);
    }

    public function refresh(Request $request): JsonResponse
    {
        if ($token = $request->bearerToken()) {
            $this->jwt->invalidateToken($token);
        }

        return $this->tokenResponse($request->user());
    }

    public function logout(Request $request): JsonResponse
    {
        if ($token = $request->bearerToken()) {
            $this->jwt->invalidateToken($token);
        }

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }

    private function tokenResponse(User $user, int $status = 200): JsonResponse
    {
        return response()->json([
            'token' => $this->jwt->generateToken($user),
            'token_type' => 'Bearer',
            'expires_in' => $this->jwt->ttlSeconds(),
            'user' => $user,
        ], $status);
    }
}
