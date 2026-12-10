<?php

namespace App\Services;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class UserService
{
    public function editUser() {}

    public function user(): JsonResponse
    {
        $user = Auth::user();

        return response()->json([
            'user' => $user,
        ]);
    }
}
