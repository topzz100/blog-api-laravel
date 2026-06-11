<?php

namespace App\Http\Services;

use App\Http\Resources\Api\V1\UserResource;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function register(array $data): array
    {
        $user = User::create($data);

        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => new UserResource($user),
            'token' => $token,
        ];
    }

    public function login(array $data): array|bool
    {

        $user = User::where('username', $data['username'])->first();
        if (! $user) {
            return false;
        }

        if (! Hash::check($data['password'], $user->password)) {
            return false;
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return [
            'user' => new UserResource($user),
            'token' => $token,
        ];
    }
}
