<?php

namespace App\Services\Auth;

use App\Models\User;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class AuthService
{
    public function login(array $data)
    {
        try {
            if (! $token = JWTAuth::attempt($data)) {
                return ['error' => 'invalid_credentials'];
            }
        } catch (JWTException $e) {
            return ['error' => 'could_not_create_token'];
        }

        $user = JWTAuth::user();
        $user->token = $token;

        return $user;
    }

    public function register(array $data)
    {
        return User::create($data);
    }

    public function logout(): true
    {
        auth('api')->logout();
        return true;
    }
}