<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\WriterController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [HomeController::class, 'index']);
Route::get('/category', [CategoryController::class, 'index']);
Route::get('/category/{id}', [CategoryController::class, 'detail']);
Route::get('/writers', [WriterController::class, 'index']);
Route::get('/about', function () {
    return view('about');
});

Route::view('/about', 'about');
Route::get('/post/{id}', [PostController::class, 'show']);
Route::get('/writer/{id}', [WriterController::class, 'show']);
