<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\UsersController;
use Illuminate\Support\Facades\Route;

Route::get('/user', [UsersController::class, 'index']);

Route::post('/user', [UsersController::class, 'store']);

Route::get('/books',[BookController::class,'index']);

Route::post('/books',[BookController::class,'store']);

Route::get('/user/{user_id}/borrow/{book_id}', [UsersController::class, 'borrowBook']);

Route::get('/user/{user_id}/return/{book_id}', [UsersController::class, 'returnBook']);
