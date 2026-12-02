<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

//Home
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


//Home
Route::get('/home', function () {
    return view('home');
})-> name('home');

//About
Route::get('/about', function () {
    return view('about');
})-> name('about');

//Impact
Route::get('/impact', function () {
    return view('impact');
})-> name('impact');

//Projects
Route::get('/projects', function () {
    return view('projects');
})-> name('projects');

//Donate
Route::get('/donation', function () {
    return view('donation');
})-> name('donation');

//Receipts
Route::get('/receipts', function () {
    return view('receipts');
})-> name('receipts');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/home', function () {
    return view('home');
})->name('home');

require __DIR__ . '/auth.php';
