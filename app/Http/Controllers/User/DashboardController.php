<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $userId = $request->user()->id;

        $totalBookings = Booking::where('user_id', $userId)->count();
        $pendingBookings = Booking::where('user_id', $userId)->where('status', 'pending')->count();
        $approvedBookings = Booking::where('user_id', $userId)->where('status', 'approved')->count();
        $completedBookings = Booking::where('user_id', $userId)->where('status', 'completed')->count();
        $totalSpent = Booking::where('user_id', $userId)
            ->whereIn('status', ['approved', 'completed'])
            ->sum('total_price');

        $latestBookings = Booking::with('service')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'totalBookings',
            'pendingBookings',
            'approvedBookings',
            'completedBookings',
            'totalSpent',
            'latestBookings'
        ));
    }
}