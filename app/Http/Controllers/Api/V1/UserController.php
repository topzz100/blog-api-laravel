<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __construct(protected UserService $userService) {}

    //
    public function user(Request $request)
    {
        $data = $this->userService->getuserData($request->user());

        return response()->json([
            'message' => 'User retrieved successfully',
            'data' => $data,
        ]);
    }

    public function destroy(Request $request)
    {
        // $user = $request->user();
        // $user->tokens()->delete();
        // $user->delete();
        $this->userService->deleteUser($request->user());

        return response()->json([
            'message' => 'User deleted successfully',
        ]);
    }

    public function logout(Request $request)
    {
        $this->userService->logoutUser($request->user());

        return response()->json([
            'message' => 'Logout successful',
        ]);
    }
}
