<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->role === 'admin'
            || $booking->user_id === $user->id
            || $booking->event->organizer_id === $user->id;
    }
}
