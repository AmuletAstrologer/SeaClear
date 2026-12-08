<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        if ($user->role === 'admin' || $user->role === 'support') {
            $role = ucfirst($user->role);
            $users = User::query()
                ->latest()
                ->orderByDesc('id')
                ->limit(5)
                ->get(['id', 'name', 'created_at']);

            $totalUsers = $users->count();
            $staffCount = User::query()
                ->where('role', 'support')
                ->count();


            return view('supportdashboard', compact('role', 'users', 'totalUsers', 'staffCount'));
        }
        $role = ucfirst($user->role);
        return view('dashboard', compact('role'));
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

    public function makeSupport(User $user)
    {

        $user->update(['role' => 'support']);
        return redirect()->route('dashboard.users');
    }

    public function userdetails(User $user)
    {

        $role = ucfirst($user->role);

        $userinformation = User::query()
            ->where('id', $user)->first();
        return view('dashboard.userdetails', compact('userinformation', 'role'));
    }
}
