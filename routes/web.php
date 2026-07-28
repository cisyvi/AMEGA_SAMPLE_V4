<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home']);
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
