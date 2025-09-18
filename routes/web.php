<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TagController;

Route::get('/', function () {
    return view('welcome'); // Homepage
})->name('home');

// Resource routes (automatically create index, create, store, edit, etc.)
Route::resource('posts', PostController::class);
Route::resource('tags', TagController::class);

Route::get('/', function () {
    return view('welcome');
});
