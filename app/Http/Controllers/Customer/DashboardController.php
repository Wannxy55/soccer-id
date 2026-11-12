<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $recentBookings = Booking::with('field')
            ->where('user_id', Auth::id())
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact('recentBookings'));
    }
}