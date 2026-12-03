<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DonateController extends Controller
{
    public function create(): View
    {
        return view('donate');
    }

    public function store(Request $request): RedirectResponse
    {
        $donation = $request->validate([
            'frequency' => ['required', 'in:one_time,monthly'],
            'amount' => ['required', 'numeric', 'min:1', 'max:100000'],
            'currency' => ['required', 'in:EUR,USD'],
        ]);

        $request->session()->put('pending_donation', $donation);

        if ($donation['frequency'] === 'monthly' && $request->user() === null) {
            $request->session()->put(
                'url.intended',
                route('donate.thank-you', absolute: false),
            );

            return redirect()->route('register');
        }

        return redirect()->route('donate.thank-you');
    }
}
