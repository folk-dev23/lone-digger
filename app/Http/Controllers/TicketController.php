<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Barryvdh\DomPDF\Facade\Pdf;

class TicketController extends Controller
{
    public function download(Ticket $ticket)
    {
        $ticket->load('booking.event', 'booking.user');
        abort_unless(auth()->id() === $ticket->booking->user_id || auth()->user()->role === 'admin', 403);

        return Pdf::loadView('tickets.pdf', compact('ticket'))->download($ticket->ticket_code.'.pdf');
    }
}
