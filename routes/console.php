<?php

use App\Models\Donation;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('donations:simulate-monthly', function (): void {
    $now = now();

    Donation::query()
        ->where('monthly', true)
        ->where('next_charge_at', '<=', $now)
        ->lazyById()
        ->each(fn (Donation $donation) => $donation->simulateRenewal($now));
})->purpose('Record due simulated monthly donations');

Schedule::command('donations:simulate-monthly')->hourly();
