<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\BookController;


Route::controller(RegisterController::class)->group(function () {
    Route::post('register', 'saveUser');
    Route::get('getProfile', 'getProfile');

});

Route::get('login', [LoginController::class, 'login'])->name('login');


Route::middleware('auth:api')->group(function () {
    Route::controller(BookController::class)->group(function () {
        Route::post('books', 'saveBook');
        Route::get('books', 'getBooks');
        Route::get('book/{book_id}', 'fetchOneBook');
        Route::post('book/{book_id}', 'updateBook');
        Route::delete('book/{book_id}', 'deleteBook');
        Route::get('getProfile', 'getProfile');
    });
});


