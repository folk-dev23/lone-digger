<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Organizer\PaymentApprovalController;
use App\Models\Payment;
use App\Services\TicketIssuer;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(): View
    {
        return view('admin.payments.index', [
            'payments' => Payment::with('booking.user', 'booking.event')->latest()->paginate(20),
        ]);
    }

    public function approve(Payment $payment, TicketIssuer $issuer)
    {
        return app(PaymentApprovalController::class)->approve($payment, $issuer);
    }

    public function reject(Payment $payment)
    {
        return app(PaymentApprovalController::class)->reject($payment);
    }
}
