<?php

namespace App\Http\Controllers\Organizer;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\View\View;

class OrganizerDashboardController extends Controller
{
    public function index(): View
    {
        $eventIds = auth()->user()->organizedEvents()->pluck('id');
        $approvedBookings = Booking::whereIn('event_id', $eventIds)->where('payment_status', PaymentStatus::Approved);

        $revenueByMonth = (clone $approvedBookings)
            ->selectRaw('DATE_FORMAT(created_at, "%Y-%m") as month, SUM(total_price) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        $salesByEvent = Booking::whereIn('event_id', $eventIds)
            ->where('payment_status', PaymentStatus::Approved)
            ->with('event:id,title')
            ->get()
            ->groupBy('event.title')
            ->map(fn ($rows) => $rows->sum('quantity'));

        return view('dashboard.organizer', [
            'totalEvents' => auth()->user()->organizedEvents()->count(),
            'totalRevenue' => (clone $approvedBookings)->sum('total_price'),
            'totalAttendees' => (clone $approvedBookings)->sum('quantity'),
            'pendingPayments' => Payment::whereHas('booking.event', fn ($query) => $query->whereIn('id', $eventIds))->where('status', PaymentStatus::Uploaded)->count(),
            'revenueLabels' => $revenueByMonth->keys(),
            'revenueData' => $revenueByMonth->values(),
            'salesLabels' => $salesByEvent->keys(),
            'salesData' => $salesByEvent->values(),
        ]);
    }
}
