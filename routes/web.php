<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\BlogController;
Route::get('/', function () {
    return view('home');
})->name('home');
Route::get('/home', function () {
    return view('home');
})->name('home');
Route::get('/vision', function () {
    return view('about_us/vision');
})->name('vision');
Route::get('/ethos', function () {
    return view('about_us/ethos');
})->name('ethos');
Route::resource('projects', ProjectController::class);
Route::resource('galleries', GalleryController::class);
Route::resource('products', ProductController::class);
Route::resource('testimonials', TestimonialController::class);
Route::resource('blogs', BlogController::class);