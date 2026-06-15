<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class TicketIssuer
{
    public function issueFor(Booking $booking): void
    {
        if ($booking->tickets()->exists()) {
            return;
        }

        for ($index = 0; $index < $booking->quantity; $index++) {
            $code = $this->makeCode();

            Ticket::create([
                'booking_id' => $booking->id,
                'ticket_code' => $code,
                'qr_code' => base64_encode(QrCode::format('png')->size(320)->generate($code)),
                'status' => 'valid',
            ]);
        }
    }

    private function makeCode(): string
    {
        do {
            $code = 'LD-2026-'.Str::upper(Str::random(6));
        } while (Ticket::where('ticket_code', $code)->exists());

        return $code;
    }
}
