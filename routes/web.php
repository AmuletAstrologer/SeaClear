<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\ProjectController;


//Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


//Home
Route::get('/', function () {
    return view('home');
})->name('home');

//About
Route::get('/about', function () {
    return view('about');
})->name('about');

//Impact
Route::get('/impact', function () {
    return view('impact');
})->name('impact');

//Projects
Route::get('/project', function () {
    return view('project');
})->name('project');

//Donatieformulier tonen
Route::get('/donate', [DonateController::class, 'create'])
    ->name('donate.create');

//Donatieformulier verwerken
Route::post('/donate', [DonateController::class, 'store'])
    ->name('donate.store');

//Bedankpagina
Route::view('/thank-you', 'thank-you')
    ->name('donate.thank-you');

Route::view('/user-impact', 'user-impact')
    ->name('user-impact');


//Receipts
Route::get('/receipt', function () {
    return view('receipt');
})->name('receipt');


//Test
Route::get('/test', function () {
    return view('test');
})->name('test');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

//Route::middleware(['auth', 'admin'])->group(function () {
//    Route::post('/projects', [ProjectController::class, 'store']);
//    Route::put('/projects/{project}', [ProjectController::class, 'update']);
//});

require __DIR__ . '/auth.php';
