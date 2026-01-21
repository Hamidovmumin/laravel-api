<?php
use App\Http\Controllers\Api\NewsApiController, App\Http\Controllers\Api\NewsController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::get('/news', [NewsApiController::class, 'index']);
Route::post('/news', [NewsApiController::class, 'store']);
Route::post('/news', [NewsController::class, 'store']);
Route::put('/news/{id}', [NewsApiController::class, 'update']);
Route::delete('/news/{id}', [NewsApiController::class, 'destroy']);

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
