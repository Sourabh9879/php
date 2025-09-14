<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/signup',[UserController::class,'addUser']);
Route::post('/login',[UserController::class,'login']);

Route::group(['middleware'=>"auth:sanctum"],function(){
    Route::get('/users',[UserController::class,'ShowUser']);
    Route::put('/update-user/{id}',[UserController::class,'updateUser']);
    Route::delete('/delete/{id}',[UserController::class,'delete']);
    Route::post('/logout',[UserController::class,'logout']);

});

Route::get('/login',[UserController::class,'login'])->name('login');

