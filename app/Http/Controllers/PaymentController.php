<?php

namespace App\Http\Controllers;

use App\Enums\PaymentStatus;
use App\Http\Requests\PaymentUploadRequest;
use App\Models\Booking;

class PaymentController extends Controller
{
    public function store(PaymentUploadRequest $request, Booking $booking)
    {
        $path = $request->file('slip_image')->store('payment-slips', 'public');

        $booking->payment()->updateOrCreate(
            ['booking_id' => $booking->id],
            [
                'slip_image' => $path,
                'amount' => $request->amount,
                'payment_date' => $request->payment_date,
                'status' => PaymentStatus::Uploaded,
            ]
        );

        $booking->update(['payment_status' => PaymentStatus::Uploaded]);

        return back()->with('status', 'Payment slip uploaded. Please wait for approval.');
    }
}
