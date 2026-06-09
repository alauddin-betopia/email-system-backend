<?php

namespace App\Helper;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class JwtHelper
{
    public static function generateToken(array $payload): string
    {
        $secret = env('JWT_SECRET');
        $payload['iss'] = 'S1_ADMIN_SYSTEM';
        $payload['iat'] = time();
        $payload['exp'] = time() + 300; // 5 min expiry
        return JWT::encode($payload, $secret, 'HS256');
    }

    public static function verifyToken($token): ?array
    {
        try {
            $secret = env('JWT_SECRET');
            return (array) JWT::decode($token, new Key($secret, 'HS256'));
        } catch (\Throwable $e) {
            return null;
        }
    }
}
