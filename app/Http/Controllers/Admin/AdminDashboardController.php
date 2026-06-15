<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Event;
use App\Models\Payment;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard.admin', [
            'users' => User::count(),
            'events' => Event::count(),
            'bookings' => Booking::count(),
            'payments' => Payment::latest()->with('booking.user', 'booking.event')->take(10)->get(),
        ]);
    }
}
