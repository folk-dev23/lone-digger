<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function approve(User $user, Payment $payment): bool
    {
        return $user->role === 'admin' || $payment->booking->event->organizer_id === $user->id;
    }
}
