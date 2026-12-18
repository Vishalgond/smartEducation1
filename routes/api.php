<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/hello', function(){
    return response()->json(['message'=>'hello world','status'=>200]);
});

Route::post('/register',[ApiController::class,'register']);
Route::post('/login',[ApiController::class,'login'])->name('login');
Route::middleware('auth:sanctum')->group(function(){
    Route::get('/users',[ApiController::class,'users']);
    Route::get('/logout',[ApiController::class,'logout']);
});

Route::get('/data',[ApiController::class,'data']);
Route::delete('/delete-user/{id}',[ApiController::class,'deleteUser']);
Route::put('/update-user/{id}',[ApiController::class,'updateUser']);

