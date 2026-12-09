<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $role = ucfirst($user->role);
        $totalDonations = $user->donations()->count();
        $donations = $user->donations()
            ->latest()
            ->limit(5)
            ->get(['id', 'amount', 'currency', 'monthly', 'created_at']);

        return view('userdashboard', compact('role', 'totalDonations', 'donations'));
    }

    public function donations(Request $request): View
    {
        $user = $request->user();
        $role = ucfirst($user->role);
        $donations = $user->donations()
            ->latest()
            ->get(['id', 'amount', 'currency', 'monthly', 'created_at']);

        return view('userdashboard.donations', compact('role', 'user', 'donations'));
    }
}
