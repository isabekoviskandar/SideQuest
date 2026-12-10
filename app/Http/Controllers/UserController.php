<?php

namespace App\Http\Controllers;

use App\Services\UserService;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    protected $service;

    public function __constract(UserService $userService): void
    {
        $this->service = $userService;
    }

    public function user(): JsonResponse
    {
        return $this->service->user();
    }
}
