<?php
use App\Http\Controllers\Api\{AdminController, AuthController, SyncController};
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register'])->middleware('throttle:10,1');
Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);
    Route::put('profile', [AuthController::class, 'profile']);
    Route::post('sync', [SyncController::class, 'sync']);
    Route::get('admin/users', [AdminController::class, 'index']);
    Route::patch('admin/users/{user}', [AdminController::class, 'update']);
    Route::delete('admin/users/{user}', [AdminController::class, 'destroy']);
});
