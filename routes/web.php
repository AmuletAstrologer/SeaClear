<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

// Home
Route::get('/', [HomeController::class, 'index'])->name('home');
// About
Route::get('/about', function () {
    return view('about');
})->name('about');

// Impact
Route::get('/impact', function () {
    return view('impact');
})->name('impact');

// Projects
Route::get('/project', [ProjectController::class, 'index'])->name('project');
Route::post('/project', [ProjectController::class, 'store'])->name('project.store');
Route::put('/project/{project}', [ProjectController::class, 'update'])->name('project.update');
Route::delete('/project/{project}', [ProjectController::class, 'destroy'])->name('project.destroy');

// Donatieformulier tonen
Route::get('/donate', [DonateController::class, 'create'])
    ->name('donate.create');

Route::get('/donate/{project}', [DonateController::class, 'create'])
    ->name('donate.project');

// Donatieformulier verwerken
Route::post('/donate', [DonateController::class, 'store'])
    ->name('donate.store');

// Bedankpagina
Route::get('/thank-you', [DonateController::class, 'thankYou'])
    ->name('donate.thank-you');

Route::view('/user-impact', 'user-impact')
    ->name('user-impact');

// Receipts
Route::get('/receipt', function () {
    return view('receipt');
})->name('receipt');

// Test
Route::get('/test', function () {
    return view('test');
})->name('test');

// Support
Route::get('/support', function () {
    return view('inquire');
})->name('inquire');

Route::post('/support', [SupportController::class, 'store'])
    ->name('support.store')
    ->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Support Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/supportdashboard', [DashboardController::class, 'index'])->name('supportdashboard');

    Route::get('/dashboard/edit', [DashboardController::class, 'showOwnDetails'])->name('dashboard.showowndetails');
    Route::patch('/dashboard/edit', [DashboardController::class, 'ownUserEditHandler'])
        ->name('dashboard.ownuseredithandler');

    Route::middleware('can:manage-users')->group(function () {
        Route::get('/dashboard/questions', [SupportController::class, 'index'])
            ->name('dashboard.questions');
        Route::get('/dashboard/users', [DashboardController::class, 'users'])->name('dashboard.users');
        Route::delete('/dashboard/users/{user}', [DashboardController::class, 'destroy'])->name('dashboard.delete');
        Route::post('/dashboard/users/{user}/make-support', [DashboardController::class, 'makeSupport'])
            ->middleware('can:manage-user-roles')
            ->name('dashboard.makesupport');
        Route::get('/dashboard/users/{user}', [DashboardController::class, 'userdetails'])->name('dashboard.userdetails');
        Route::patch('/dashboard/users/{user}', [DashboardController::class, 'edituserdetails'])->name('dashboard.useredithandler');
        Route::get('/dashboard/donations', [DashboardController::class, 'donations'])->name('dashboard.donations');
        Route::get('/dashboard/donations/{donation}', [UserDashboardController::class, 'showDonation'])
            ->whereNumber('donation')
            ->name('dashboard.donations.show');
        Route::patch('/dashboard/donations/{donation}/monthly', [UserDashboardController::class, 'updateMonthlyDonation'])
            ->whereNumber('donation')
            ->name('dashboard.donations.update');
        Route::delete('/dashboard/donations/{donation}/monthly', [UserDashboardController::class, 'cancelMonthlyDonation'])
            ->whereNumber('donation')
            ->name('dashboard.donations.cancel');
    });

    // User Dashboard
    Route::get('/userdashboard', [UserDashboardController::class, 'index'])->name('userdashboard');
    Route::get('/userdashboard/donations', [UserDashboardController::class, 'donations'])
        ->name('userdashboard.donations');
    Route::patch('/userdashboard/donations/{donation}', [UserDashboardController::class, 'updateMonthlyDonation'])
        ->whereNumber('donation')
        ->name('userdashboard.donations.update');
    Route::delete('/userdashboard/donations/{donation}/monthly', [UserDashboardController::class, 'cancelMonthlyDonation'])
        ->whereNumber('donation')
        ->name('userdashboard.donations.cancel');

    Route::get('/userdashboard/donations/{donation}', [UserDashboardController::class, 'showDonation'])
        ->whereNumber('donation')
        ->name('userdashboard.donations.show');
    Route::get('/impact', [UserDashboardController::class, 'impact'])->name('impact');
});

require __DIR__ . '/auth.php';
