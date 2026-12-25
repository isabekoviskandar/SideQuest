<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\QuestController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('v1')->group(function () {
    Route::prefix('user')->group(function () {
        Route::get('me', [UserController::class, 'user']);
    });

    Route::prefix('auth')->group(function () {
        Route::post('login', [AuthController::class, 'login']);
        Route::post('register', [AuthController::class, 'register']);
    });

    Route::prefix('category')->group(function () {
        Route::get('index', [CategoryController::class, 'index']);
        Route::get('show/{id}', [CategoryController::class, 'show']);
        Route::post('create', [CategoryController::class, 'create']);
        Route::put('update/{id}', [CategoryController::class, 'update']);
        Route::delete('delete/{id}', [CategoryController::class, 'delete']);
    });

    Route::prefix('quest')->group(function () {
        Route::get('index', [QuestController::class, 'index']);
        Route::get('user-quests', [QuestController::class, 'getUserQuests']);
        Route::post('create', [QuestController::class, 'create']);
        Route::put('update/{id}', [QuestController::class, 'update']);
        Route::delete('delete', [QuestController::class, 'delete']);
        Route::post('join/{id}', [QuestController::class, 'joinToquest']);
    });
});
