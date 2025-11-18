<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ImageController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Influencer\LinkController;
use App\Http\Controllers\Influencer\StatsController;
use Illuminate\Support\Facades\Route;

// Common
//Route::post('login', [AuthController::class, 'login']);
//Route::post('register', [AuthController::class, 'register']);
//Route::group([
//    'middleware' => 'auth:api',
//], function() {
//    Route::get('users', [AuthController::class, 'index']);
//    Route::get('user', [AuthController::class, 'user']);
//    Route::put('user/info', [AuthController::class, 'updateInfo']);
//    Route::put('user/password', [UserController::class, 'updatePassword']);
//});


// Admin
Route::prefix('admin')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);

    Route::middleware(['auth:api', 'scope:admin'])->group(function () {
        Route::get('user', [AuthController::class, 'user']);
        Route::put('user/info', [AuthController::class, 'updateInfo']);
        Route::put('user/password', [UserController::class, 'updatePassword']);

        Route::namespace('Admin')->group(function () {
            Route::post('logout', [AuthController::class, 'logout']);
            Route::get('chart', [DashboardController::class, 'chart']);
            Route::post('upload', [ImageController::class, 'upload']);
            Route::apiResource('users', UserController::class);
            Route::apiResource('roles', RoleController::class);
            Route::apiResource('products', ProductController::class);
            Route::apiResource('orders', OrderController::class)->only('index', 'show');
            Route::get('export', [OrderController::class, 'export']);
            Route::apiResource('permissions', PermissionController::class)->only('index', 'show');

        });

    });
});


// Influencer
Route::prefix('influencer')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('register', [AuthController::class, 'register']);
    Route::get('products', [\App\Http\Controllers\Influencer\ProductController::class, 'index']);

    Route::middleware(['auth:api', 'scope:influencer'])->group(function () {
        Route::get('user', [AuthController::class, 'user']);
        Route::put('user/info', [AuthController::class, 'updateInfo']);
        Route::put('user/password', [UserController::class, 'updatePassword']);

        Route::namespace('Influencer')->group(function () {
            Route::post('links', [LinkController::class, 'store']);
            Route::get('stats', [StatsController::class, 'index']);
            Route::get('rankings', [StatsController::class, 'rankings']);
        });
    });
});



Route::group([
    'prefix' => 'checkout',
], function(){
    Route::get('links/{code}', [\App\Http\Controllers\Checkout\LinkController::class, 'show']);
    Route::post('orders', [\App\Http\Controllers\Checkout\OrderController::class, 'store']);
    Route::post('orders/confirm', [\App\Http\Controllers\Checkout\OrderController::class, 'confirm']);
    Route::post('test', [\App\Http\Controllers\TestController::class, 'envelope']);
});


