<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Http\Requests\BookingRequest;
use App\Models\Booking;
use App\Models\Event;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(Event $event): View
    {
        return view('bookings.create', compact('event'));
    }

    public function store(BookingRequest $request, Event $event)
    {
        $booking = DB::transaction(function () use ($request, $event) {
            $lockedEvent = Event::whereKey($event->id)->lockForUpdate()->firstOrFail();
            abort_if($lockedEvent->available_tickets < $request->integer('quantity'), 422, 'Not enough tickets available.');

            $lockedEvent->decrement('available_tickets', $request->integer('quantity'));

            return Booking::create([
                'user_id' => $request->user()->id,
                'event_id' => $lockedEvent->id,
                'quantity' => $request->integer('quantity'),
                'total_price' => $lockedEvent->ticket_price * $request->integer('quantity'),
                'booking_status' => BookingStatus::Pending,
                'payment_status' => PaymentStatus::Pending,
            ]);
        });

        return redirect()->route('bookings.show', $booking)->with('status', 'Booking created. Upload your payment slip to continue.');
    }

    public function show(Booking $booking): View
    {
        abort_unless(auth()->id() === $booking->user_id || auth()->user()->role === 'admin', 403);

        return view('bookings.show', [
            'booking' => $booking->load(['event', 'payment', 'tickets']),
        ]);
    }
}
