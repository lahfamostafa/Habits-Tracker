<?php

use App\Http\Controllers\HabitController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\userController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register',[userController::class,'register']);
Route::post('/login',[userController::class,'login'])->middleware('throttle:5,1');
Route::post('/logout',[userController::class,'logout'])->middleware('auth:sanctum');
Route::get('/me',[userController::class,'user'])->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function (){
    Route::apiResource('/habits',HabitController::class);
});