<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

class AuthService
{
    public function login(array $credentials)
    {
        if (! $token = auth('api')->attempt($credentials)) {
            throw new \Exception('Unauthorized', 401);
        }
        return $token;
    }

    public function me()
    {
        return auth('api')->user();
    }

    public function logout()
    {
        auth('api')->logout();
        return true;
    }

    public function refresh()
    {
        return auth('api')->refresh();
    }
}
