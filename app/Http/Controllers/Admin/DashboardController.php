<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use App\Models\Payment;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Total Pendapatan dari Booking yang Terkonfirmasi
        $totalRevenue = Booking::where('status', 'confirmed')->sum('total_price');

        // Jumlah Booking Berdasarkan Status
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();

        // Jumlah Lapangan Aktif
        $totalFields = Field::count();

        // 5 Transaksi Terbaru
        $recentBookings = Booking::with(['user', 'field', 'payment'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalRevenue',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'totalFields',
            'recentBookings'
        ));
    }
}