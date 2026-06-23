<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/setup', [AuthController::class, 'showRegister']);
Route::post('/setup',[AuthController::class, 'register']); 

Route::get('/log', [AuthController::class, 'showLog'])->name('log');
Route::post('/log', [AuthController::class, 'log']);

Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/dashboard1', function () {
    return view('dashboard1');
})->middleware('auth'); 
