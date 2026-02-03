<?php
use App\Http\Controllers\Api\V1\UserController;
use App\Http\Controllers\Api\V1\PressingController;
use App\Http\Controllers\Api\V1\LocationController;
use App\Http\Controllers\Api\V1\MessageController;
use App\Http\Controllers\Api\V1\CartItemController;
 use App\Http\Controllers\Api\MCP_V1\McpPressingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Private route
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {

    // CartItem routes
    Route::post('/cart-items', [CartItemController::class, 'createCartItem']);

    //Message
    Route::get('/conversation/{user}', [MessageController::class, 'conversation']);
    Route::post('/message/send', [MessageController::class, 'send']);
    Route::post('/user/fcm-token', [UserController::class, 'updateFcmToken']);
});

//Public routes
Route::prefix('v1')->group(function () {

    // Vérification OTP
    Route::post('/users/verify-otp', [UserController::class, 'verifyOtp']);

    //User
    Route::post('/users/register', [UserController::class, 'createUser']);
    Route::post('/users/login', [UserController::class, 'login']);

    //Location
    Route::get('/my-location', [LocationController::class, 'getUserLocation']);

    //Pressing
    Route::get('/pressings/nearby', [PressingController::class, 'nearby']);
    Route::get('/pressings/search', [PressingController::class, 'search']);
    Route::get('/pressings/{id}', [PressingController::class, 'show']);
   
    Route::post('/mcp/pressing-nearby', [McpPressingController::class, 'nearby']);

    //Rating
});