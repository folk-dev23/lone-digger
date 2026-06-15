<?php

namespace App\Http\Controllers\Organizer;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\TicketIssuer;
use Illuminate\Support\Facades\DB;

class PaymentApprovalController extends Controller
{
    public function approve(Payment $payment, TicketIssuer $issuer)
    {
        $this->authorizePayment($payment);

        DB::transaction(function () use ($payment, $issuer): void {
            $payment->update(['status' => PaymentStatus::Approved]);
            $payment->booking->update([
                'booking_status' => BookingStatus::Confirmed,
                'payment_status' => PaymentStatus::Approved,
            ]);
            $issuer->issueFor($payment->booking);
        });

        return back()->with('status', 'Payment approved and tickets issued.');
    }

    public function reject(Payment $payment)
    {
        $this->authorizePayment($payment);
        $payment->update(['status' => PaymentStatus::Rejected]);
        $payment->booking->update(['payment_status' => PaymentStatus::Rejected]);

        return back()->with('status', 'Payment rejected.');
    }

    private function authorizePayment(Payment $payment): void
    {
        $payment->loadMissing('booking.event');
        abort_unless(auth()->user()->role === 'admin' || $payment->booking->event->organizer_id === auth()->id(), 403);
    }
}
