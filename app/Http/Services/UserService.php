<?php

namespace App\Http\Services;

use App\Http\Resources\Api\V1\UserResource;

class UserService
{
    public function getUserData($user)
    {
        return [
            'user' => new UserResource($user),
        ];
    }

    public function deleteUser($user)
    {
        $user->tokens()->delete();
        $user->delete();

    }

    public function logoutUser($user)
    {
        $user->currentAccessToken()->delete();
    }
}
