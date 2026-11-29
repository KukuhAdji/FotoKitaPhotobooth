<?php

use App\Http\Controllers\BranchLocationController;
use App\Http\Controllers\GuestReviewController;
use App\Http\Controllers\LandingPageController;
use Illuminate\Support\Facades\Route;

// Halaman utama landing page + daftar ulasan.
Route::get('/', [LandingPageController::class, 'index'])->name('home');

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

// Halaman informasi FotoKita.
Route::view('/about', 'pages.about')->name('about');
Route::view('/services', 'pages.services')->name('services');
Route::view('/booking', 'pages.booking')->name('booking');
Route::view('/contact', 'pages.contact')->name('contact');
Route::view('/gallery', 'pages.gallery')->name('gallery');

// Halaman Our Location + endpoint GeoJSON untuk peta GIS cabang.
Route::get('/location', [BranchLocationController::class, 'index'])->name('location');
Route::get('/lokasi-cabang', fn () => redirect()->route('location'))->name('branches.index');
Route::get('/api/branches/geojson', [BranchLocationController::class, 'geojson'])->name('branches.geojson');
