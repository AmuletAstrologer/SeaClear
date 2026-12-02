<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::view('/about', 'about')->name('about');
Route::view('/impact', 'page-unavailable', ['title' => 'Impact'])->name('impact');
Route::view('/projects', 'page-unavailable', ['title' => 'Projects'])->name('projects');
Route::view('/donation', 'page-unavailable', ['title' => 'Donation'])->name('donation');
Route::view('/receipts', 'page-unavailable', ['title' => 'Receipts'])->name('receipts');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/home', function () {
    return view('home');
})->name('home');

require __DIR__.'/auth.php';
