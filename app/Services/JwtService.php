<?php

namespace App\Services;

use App\Models\User;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use RuntimeException;

class JwtService
{
    private function secret(): string
    {
        $secret = (string) (config('jwt.secret') ?: config('app.key'));
        if ($secret === '') {
            throw new RuntimeException('JWT secret belum dikonfigurasi.');
        }

        return $secret;
    }

    public function ttlSeconds(): int
    {
        return max(60, (int) config('jwt.ttl', 1440) * 60);
    }

    public function generateToken(User $user): string
    {
        $now = time();
        $payload = [
            'iss' => config('app.url'),
            'sub' => $user->id_user,
            'username' => $user->username,
            'role' => $user->role ?? 'user',
            'iat' => $now,
            'exp' => $now + $this->ttlSeconds(),
            'jti' => Str::random(32),
        ];

        return JWT::encode($payload, $this->secret(), 'HS256');
    }

    public function decodeToken(string $token): object
    {
        $decoded = JWT::decode($token, new Key($this->secret(), 'HS256'));

        if (isset($decoded->jti) && Cache::has($this->blacklistKey($decoded->jti))) {
            throw new RuntimeException('Token sudah tidak berlaku (logout).');
        }

        return $decoded;
    }

    public function invalidateToken(string $token): void
    {
        $decoded = JWT::decode($token, new Key($this->secret(), 'HS256'));

        if (! isset($decoded->jti, $decoded->exp)) {
            return;
        }

        $remaining = max(1, (int) $decoded->exp - time());
        Cache::put($this->blacklistKey($decoded->jti), true, $remaining);
    }

    private function blacklistKey(string $jti): string
    {
        return "jwt_blacklist:{$jti}";
    }
}
