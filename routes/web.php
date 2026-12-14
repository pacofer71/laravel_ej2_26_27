<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('posts', PostController::class);
Route::patch('posts1/{post}', [PostController::class, 'cambiarEstado'])->name('posts.estado');
