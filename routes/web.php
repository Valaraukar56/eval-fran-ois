<?php

use App\Http\Controllers\ArticleController;
Route::resource('articles', ArticleController::class);
Route::get('/', [ArticleController::class, 'index'])->name('my_index');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
