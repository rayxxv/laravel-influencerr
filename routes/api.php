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
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

//Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//    return $request->user();
//});

Route::post('login', [AuthController::class, 'login']);

Route::post('register', [AuthController::class, 'register']);


//Common
Route::group([
    'middleware' => 'auth:api'
], function(){
    Route::get('user', [AuthController::class, 'User']);
    Route::put('users/info', [AuthController::class, 'updateInfo']);
    Route::put('users/password', [AuthController::class, 'updatePassword']);
});

//Admin
Route::group([
    'middleware' => ['auth:api', 'scope:admin'],
    'prefix' => 'admin',
    ], function(){
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('chart', [DashboardController::class, 'chart']);
    Route::post('upload', [ImageController::class, 'upload']);
    Route::get('export', [OrderController::class, 'export']);

    Route::apiResource('permissions', PermissionController::class)->only('index');
    Route::apiResource('users', UserController::class);
    Route::apiResource('roles', RoleController::class);
    Route::apiResource('products', ProductController::class);
    Route::apiResource('orders', OrderController::class)->only('index', 'show');
});
//influencer
Route::group([
    'prefix' => 'influencer',
    'namespace' => 'Influencer'
], function(){
    Route::get('products', [\App\Http\Controllers\Influencer\ProductController::class, 'index']);

    Route::group([
        'middleware' => ['auth:api', 'scope:influencer']
    ], function(){
       Route::post('links', [LinkController::class, 'store']);

    });

});


