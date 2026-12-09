<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $role = ucfirst($request->user()->role);

        return view('userdashboard', compact('role'));
    }
}
