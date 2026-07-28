<?php

use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home']);
Route::post('/contact', [ContactController::class, 'submit'])->name('contact.submit');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');
