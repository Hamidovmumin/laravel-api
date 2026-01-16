<?php
use App\Http\Controllers\Api\NewsApiController;
use Illuminate\Support\Facades\Route;

Route::get('/news', [NewsApiController::class, 'index']);
Route::post('/news', [NewsApiController::class, 'store']);
Route::put('/news/{id}', [NewsApiController::class, 'update']);
Route::delete('/news/{id}', [NewsApiController::class, 'destroy']);
