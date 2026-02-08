<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RideController; // ✅ Make sure you import this

// Homepage
Route::get('/', function () {
    return view('home');
})->name('home');

// Rides page
Route::get('/rides', [RideController::class, 'index'])->name('rides.index');
Route::get('/rides', function () {
    return view('rides');
})->name('rides.index');
