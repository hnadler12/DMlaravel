<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('home');
});

Route::post('/login', [UserController::class, 'login']);
Route::get('/logout', [UserController::class, 'logout']);

Route::get('/dashboard', [UserController::class, 'dashboard']);


Route::get('/articles/create', [ArticleController::class, 'create']);
Route::post('/articles/store', [ArticleController::class, 'store']);
