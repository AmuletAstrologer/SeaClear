<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Donation;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = auth()->user();

        if ($user->role === 'admin' || $user->role === 'support') {
            $role = ucfirst($user->role);

            $donations = Donation::query()
                ->latest()
                ->orderByDesc('created_at')
                ->limit(5)
                ->get(['user_id', 'amount', 'currency', 'monthly']);

            $users = User::query()
                ->latest()
                ->orderByDesc('id')
                ->limit(5)
                ->get(['id', 'name', 'created_at']);

            $questions = Question::all();

            $totalSupportQuestions = $questions->count();
            $totalDonations = $donations->count();
            $totalUsers = $users->count();
            $staffCount = User::query()
                ->where('role', 'support')
                ->count();

            return view('supportdashboard', compact('role', 'totalSupportQuestions', 'users', 'totalUsers', 'totalDonations', 'staffCount', 'donations'));
        }

        return redirect()->route('userdashboard');
    }

    public function users()
    {
        $user = auth()->user();
        $role = ucfirst($user->role);
        $allUsers = User::all();

        return view('dashboard.users', compact('allUsers', 'role'));
    }

    public function destroy(User $user)
    {

        $user->delete();

        return redirect()->route('dashboard.users');
    }

    public function makesupport(User $user)
    {

        $user->update(['role' => 'support']);

        return redirect()->route('dashboard.users');
    }

    public function userdetails(User $user)
    {
        $role = ucfirst($user->role);

        return view('dashboard.userdetails', compact('user', 'role'));
    }

    public function edituserdetails(Request $request, User $user): RedirectResponse
    {
        $rules = [
            'name' => ['required'],
            'email' => ['required', 'email'],
        ];

        if ($request->user()->role === 'admin') {
            $rules['role'] = ['required', Rule::in(['user', 'support', 'admin'])];
        }

        $validated = $request->validate($rules);
        $user->update($validated);

        return redirect()->route('dashboard.users');
    }

    public function showOwnDetails(Request $request): View
    {
        $ownUser = $request->user();
        $role = ucfirst($ownUser->role);

        return view('dashboard.showowndetails', compact('ownUser', 'role'));
    }

    public function ownUserEditHandler(ProfileUpdateRequest $request): RedirectResponse
    {
        $ownUser = $request->user();
        $ownUser->fill($request->validated());

        if ($ownUser->isDirty('email')) {
            $ownUser->email_verified_at = null;
        }

        $ownUser->save();

        return redirect()->route('dashboard.showowndetails');
    }

    public function donations(): View
    {
        $user = auth()->user();
        $role = ucfirst($user->role);

        $allDonations = Donation::query()
            ->with('user:id,name,email')
            ->latest()
            ->get();
        $regions = Donation::REGIONS;
        $paymentMethods = Donation::PAYMENT_METHODS;

        return view('dashboard.donations', compact('allDonations', 'role', 'regions', 'paymentMethods'));
    }
}
