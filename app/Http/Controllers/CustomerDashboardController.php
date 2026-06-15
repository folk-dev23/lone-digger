<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use Illuminate\View\View;

class CustomerDashboardController extends Controller
{
    public function index(): View
    {
        $bookings = auth()->user()->bookings()->with(['event', 'tickets'])->latest()->paginate(10);

        return view('dashboard.customer', [
            'bookings' => $bookings,
            'totalBookings' => auth()->user()->bookings()->count(),
            'approvedTickets' => auth()->user()->bookings()->where('payment_status', PaymentStatus::Approved)->withCount('tickets')->get()->sum('tickets_count'),
            'pendingPayments' => auth()->user()->bookings()->whereIn('payment_status', [PaymentStatus::Pending, PaymentStatus::Uploaded])->count(),
        ]);
    }
}
