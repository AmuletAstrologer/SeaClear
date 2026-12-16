<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\User;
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
        $userRole = $user->role ?? 'user';
        if ($userRole === 'user') {
            $donation = $user->donations()
                ->with('user:id,name,email')
                ->findOrFail($donation);
        } elseif (in_array($userRole, ['admin', 'support'], true)) {
            $donation = Donation::query()
                ->with('user:id,name,email')
                ->findOrFail($donation);
        } else {
            abort(403);
        }

        $role = ucfirst($userRole);
        $regions = Donation::REGIONS;
        $paymentMethods = Donation::PAYMENT_METHODS;
        $isStaff = in_array($userRole, ['admin', 'support'], true);
        $donationsRoute = route($isStaff ? 'dashboard.donations' : 'userdashboard.donations');
        $monthlyDonationUpdateRoute = $isStaff
            ? route('dashboard.donations.update', $donation)
            : route('userdashboard.donations.update', $donation);
        $monthlyDonationCancelRoute = in_array($userRole, ['user', 'admin', 'support'], true)
            ? route($isStaff ? 'dashboard.donations.cancel' : 'userdashboard.donations.cancel', $donation)
            : null;

        return view('userdashboard.donation-details', compact(
            'role',
            'donation',
            'regions',
            'paymentMethods',
            'donationsRoute',
            'monthlyDonationUpdateRoute',
            'monthlyDonationCancelRoute',
        ));
    }

    public function updateMonthlyDonation(Request $request, int $donation): RedirectResponse
    {
        $plan = $this->findActiveMonthlyDonation($request, $donation);

        $validated = $request->validateWithBag('monthlyDonation', [
            'amount' => Donation::AMOUNT_RULES,
        ]);

        $plan->timestamps = false;
        $plan->update(['next_monthly_amount' => $validated['amount']]);

        return redirect()->route($this->donationDetailsRoute($request->user()), $plan)
            ->with('monthly_donation_updated', true);
    }

    public function cancelMonthlyDonation(Request $request, int $donation): RedirectResponse
    {
        $userRole = $request->user()->role ?? 'user';
        abort_unless(in_array($userRole, ['user', 'admin', 'support'], true), 403);

        $plan = $this->findActiveMonthlyDonation($request, $donation);
        $plan->timestamps = false;
        $plan->update([
            'next_monthly_amount' => null,
            'next_charge_at' => null,
        ]);

        return redirect()->route($this->donationDetailsRoute($request->user()), $plan)
            ->with('monthly_donation_cancelled', true);
    }

    private function findActiveMonthlyDonation(Request $request, int $donation): Donation
    {
        $user = $request->user();
        $userRole = $user->role ?? 'user';
        $query = Donation::query()
            ->where('monthly', true)
            ->whereNotNull('next_charge_at');

        if ($userRole === 'user') {
            $query->whereBelongsTo($user);
        } elseif (! in_array($userRole, ['admin', 'support'], true)) {
            abort(403);
        }

        return $query->findOrFail($donation, ['id', 'user_id', 'amount', 'currency', 'next_monthly_amount', 'next_charge_at']);
    }

    private function donationDetailsRoute(User $user): string
    {
        return in_array($user->role ?? 'user', ['admin', 'support'], true)
            ? 'dashboard.donations.show'
            : 'userdashboard.donations.show';
    }

    public function impact()
    {
        $member = auth()->user();
        $latestDonatedRegion = Donation::query()->latest()->where('user_id', auth()->id())->first();
        $totalDonations = Donation::query()->where('user_id', auth()->id())->count();
        $role = ucfirst($member->role);

        return view('userdashboard.impact', compact('role', 'latestDonatedRegion', 'totalDonations', 'member'));
    }
}
