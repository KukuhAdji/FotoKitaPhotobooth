<?php

use App\Http\Controllers\GuestReviewController;
use App\Http\Controllers\LandingPageController;
use Illuminate\Support\Facades\Route;

// Halaman utama landing page + daftar ulasan.
Route::get('/', [LandingPageController::class, 'index'])->name('home');

// Route CRUD ulasan tamu (Create, Read, Update, Delete).
// Route publik ulasan tamu: hanya baca (index/show) dan kirim ulasan baru (store).
// Edit & hapus ulasan sengaja TIDAK disediakan di halaman publik;
// tugas moderasi tersebut nantinya ditangani lewat dashboard admin (dengan role admin).
Route::get('/reviews', [GuestReviewController::class, 'index'])->name('reviews.index');
Route::post('/reviews', [GuestReviewController::class, 'store'])
    ->middleware('throttle:3,1')
    ->name('reviews.store');
Route::get('/reviews/{review}', [GuestReviewController::class, 'show'])
    ->whereNumber('review')
    ->name('reviews.show');
Route::match(['put', 'patch'], '/reviews/{review}', [GuestReviewController::class, 'update'])
    ->whereNumber('review')
    ->name('reviews.update');
Route::delete('/reviews/{review}', [GuestReviewController::class, 'destroy'])
    ->whereNumber('review')
    ->name('reviews.destroy');

// Halaman informasi FotoKita.
Route::view('/about', 'pages.about')->name('about');
Route::view('/services', 'pages.services')->name('services');
Route::view('/booking', 'pages.booking')->name('booking');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/gallery', 'pages.gallery')->name('gallery');
Route::view('/location', 'pages.location')->name('location');
