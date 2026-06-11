<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\LoginRequest;
use App\Http\Requests\Api\V1\RegisterRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Http\Services\AuthService;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(protected AuthService $authService) {}

    //
    public function register(RegisterRequest $request)
    {
        // $user = User::create($request->validated());

        // $token = $user->createToken('auth-token')->plainTextToken;

        $data = $this->authService->register($request->validated());

        return response()->json([
            'message' => 'User registered successfully',
            'data' => $data,
        ], 201);
    }

    public function login(LoginRequest $request)
    {
        $data = $this->authService->login($request->validated());

        if (! $data) {
            return response()->json([
                'message' => 'Invalid username or password',
            ], 401);
        }

        // $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'message' => 'Login successful',
            'data' => $data,
        ], 200);
    }

    //
    // public function register(RegisterRequest $request)
    // {
    //     $user = User::create($request->validated());

    //     $token = $user->createToken('auth-token')->plainTextToken;

    //     return response()->json([
    //         'message' => 'User registered successfully',
    //         'data' => [
    //             'user' => new UserResource($user),
    //             'token' => $token,
    //         ],
    //     ], 201);
    // }

    // public function login(LoginRequest $request)
    // {
    //     $data = $request->validated();
    //     $user = User::where('username', $data['username'])->first();
    //     if (! $user) {
    //         return response()->json([
    //             'message' => 'Invalid username or password',
    //         ], 401);
    //     }

    //     if (! Hash::check($data['password'], $user->password)) {
    //         return response()->json([
    //             'message' => 'Invalid username or password',
    //         ], 401);
    //     }

    //     $token = $user->createToken('auth-token')->plainTextToken;

    //     return response()->json([
    //         'message' => 'Login successful',
    //         'data' => [
    //             'user' => new UserResource($user),
    //             'token' => $token,
    //         ],
    //     ], 200);
    // }
}
