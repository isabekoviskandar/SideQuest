<?php

namespace App\Services;

use App\Http\Requests\RegisterUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string|min:6',
        ]);

        $user = User::where('phone', $data['phone'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            return response()->json([
                'message' => 'Phone or password is incorrect try again',
            ]);
        }

        $token = $user->createToken('auth-token')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => 'Token',
        ]);
    }

    public function register(RegisterUserRequest $request)
    {
        $data = $request->validated();

        $user = User::create($data);

        return response()->json([
            'user' => $user,
        ]);
    }
}
