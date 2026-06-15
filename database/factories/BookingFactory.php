<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        $event = Event::query()->inRandomOrder()->first() ?? Event::factory()->create();
        $quantity = fake()->numberBetween(1, 4);

        return [
            'user_id' => User::factory()->state(['role' => 'customer']),
            'event_id' => $event->id,
            'quantity' => $quantity,
            'total_price' => $event->ticket_price * $quantity,
            'booking_status' => fake()->randomElement(BookingStatus::cases()),
            'payment_status' => fake()->randomElement(PaymentStatus::cases()),
        ];
    }
}
