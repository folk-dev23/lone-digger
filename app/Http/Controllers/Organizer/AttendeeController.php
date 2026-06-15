<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\View\View;

class AttendeeController extends Controller
{
    public function index(Event $event): View
    {
        abort_unless(auth()->user()->role === 'admin' || $event->organizer_id === auth()->id(), 403);

        return view('organizer.attendees.index', [
            'event' => $event,
            'bookings' => $event->bookings()->with(['user', 'tickets', 'payment'])->latest()->paginate(20),
        ]);
    }
}
