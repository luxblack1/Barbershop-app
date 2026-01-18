<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Barber;
use App\Models\Booking;

class DashboardController extends Controller
{
    /**
     * Display dashboard with statistics
     */
    public function index()
    {
        $totalUsers = User::count();
        $totalBarbers = Barber::count();
        $totalBookings = Booking::count();
        
        // Today's bookings
        $todayBookings = Booking::whereDate('booking_date', today())->get();
        $todayBookingsCount = $todayBookings->count();
        
        // Booking status counts for today
        $waitingCount = $todayBookings->where('status', 'menunggu')->count();
        $completedCount = $todayBookings->where('status', 'selesai')->count();
        $cancelledCount = $todayBookings->where('status', 'batal')->count();
        
        return view('dashboard', compact(
            'totalUsers',
            'totalBarbers', 
            'totalBookings',
            'todayBookingsCount',
            'waitingCount',
            'completedCount',
            'cancelledCount',
            'todayBookings'
        ));
    }
}
