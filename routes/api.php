<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\GoogleAuthController;
use App\Http\Controllers\DBTransactionController;
use App\Http\Controllers\Api\UserProfileController;
use App\Http\Controllers\Api\PetProfileController;
use App\Http\Controllers\Api\Pet\PalController;
use App\Http\Controllers\Api\Auth\PasswordResetController;
use App\Http\Controllers\Api\Pet\PetPostController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::post('/forgot-password', [PasswordResetController::class, 'forgotPassword']);
Route::post('/reset-password', [PasswordResetController::class, 'resetPassword']);

Route::post('/auth/google/exchange', [GoogleAuthController::class, 'exchange']);

Route::middleware('auth:sanctum')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    Route::prefix('user-profile')->group(function () {
        Route::post('/store', [UserProfileController::class, 'store']);
        Route::post('/update', [UserProfileController::class, 'update']);
    });



    Route::middleware('has.profile')->group(function (): void {
        Route::get('/user', [AuthController::class, 'user']);

        Route::prefix('pet-profile')->group(function () {
            Route::get('/', [PetProfileController::class, 'index']);
            Route::get('/{id}', [PetProfileController::class, 'show'])->whereNumber('id');
            Route::post('/store', [PetProfileController::class, 'store']);
            Route::post('/select', [PetProfileController::class, 'selectPet']);

            Route::get('/pal-suggestions', [PetProfileController::class, 'palSuggestions']);
            Route::get('/pals/{id}', [PetProfileController::class, 'showPal'])->whereNumber('id');
        });

        // pals
        Route::prefix('pals')->group(function () {
            Route::get('/', [PalController::class, 'index']);
            Route::post('/add-pal', [PalController::class, 'addPal']);
            Route::post('/confirm-pal', [PalController::class, 'confirmPal']);
        });

        // posts
        Route::prefix('posts')->group(function () {
            Route::get('/', [PetPostController::class, 'index']);
            Route::post('/store', [PetPostController::class, 'store']);
            Route::post('/{id}/react', [PetPostController::class, 'react'])->whereNumber('id');
            Route::post('/{id}/comment', [PetPostController::class, 'comment'])->whereNumber('id');
        });

    });
});

if (app()->isLocal()) {
    Route::post('/test-transaction', [DBTransactionController::class, 'testTransaction']);
}
