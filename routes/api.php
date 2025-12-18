<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\Api\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register',[AuthController::class,'register']);
Route::middleware(['throttle:5,1'])->post('login',[AuthController::class,'login']);

Route::middleware(['auth:sanctum'])->group(function (){
    Route::post('order',[OrderController::class,'createOrder']);
    Route::post('update-order',[OrderController::class,'edit']);
    Route::post('delete-order',[OrderController::class,'destroy']);
    Route::post('status',[OrderController::class,'changeOrderStatus']);

});
