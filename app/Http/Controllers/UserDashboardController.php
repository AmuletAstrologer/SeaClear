<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $role = ucfirst($user->role);
        $totalDonations = $user->donations()->count();
        $totalDonated = (float) ($user->donations()->sum('amount_eur') ?? 0);
        $bottlesRemoved = (int) floor($totalDonated * 53);
        $donations = $user->donations()
            ->latest()
            ->limit(5)
            ->get(['id', 'amount', 'currency', 'monthly', 'created_at']);

        return view('userdashboard', compact('role', 'totalDonations', 'bottlesRemoved', 'donations'));
    }

    public function donations(Request $request): View
    {
        $user = $request->user();
        $role = ucfirst($user->role);
        $donations = $user->donations()
            ->latest()
            ->get(['id', 'amount', 'currency', 'monthly', 'region', 'payment_method', 'created_at']);
        $monthlyDonations = $user->donations()
            ->where('monthly', true)
            ->whereNotNull('next_charge_at')
            ->orderBy('next_charge_at')
            ->get(['id', 'amount', 'currency', 'region', 'next_monthly_amount', 'next_charge_at']);
        $regions = Donation::REGIONS;
        $paymentMethods = Donation::PAYMENT_METHODS;

        return view('userdashboard.donations', compact('role', 'user', 'donations', 'monthlyDonations', 'regions', 'paymentMethods'));
    }

    public function showDonation(Request $request, int $donation): View
    {
        $user = $request->user();
        $donation = $user->donations()->findOrFail($donation);
        $role = ucfirst($user->role);
        $regions = Donation::REGIONS;
        $paymentMethods = Donation::PAYMENT_METHODS;

        return view('userdashboard.donation-details', compact('role', 'donation', 'regions', 'paymentMethods'));
    }

    public function updateMonthlyDonation(Request $request, int $donation): RedirectResponse
    {
        $plan = $request->user()->donations()
            ->where('monthly', true)
            ->whereNotNull('next_charge_at')
            ->findOrFail($donation, ['id']);

        $validated = $request->validateWithBag('monthlyDonation', [
            'amount' => Donation::AMOUNT_RULES,
        ]);

        $plan->timestamps = false;
        $plan->update(['next_monthly_amount' => $validated['amount']]);

        return redirect()->route('userdashboard.donations')
            ->with('monthly_donation_updated', true);
    }

    public function impact()
    {
        $user = auth()->user();
        $role = ucfirst($user->role);

        return view('userdashboard.impact', compact('role'));
    }
}
