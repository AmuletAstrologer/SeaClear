<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    function index()
    {
        $donated = false;


        if (auth()->check() && auth()->user()->donations()->exists()) {
            $donated = true;
            $latestDonatedRegion = Donation::query()->latest()->first()->where('user_id', auth()->id())->first();
            return view('home', compact('donated', 'latestDonatedRegion'));

        }
        return view('home', compact('donated'));
    }
}
