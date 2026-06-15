<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class EventFactory extends Factory
{
    public function definition(): array
    {
        $total = fake()->numberBetween(80, 800);
        $title = fake()->randomElement(['Midnight Pulse', 'Neon Basement', 'Purple Frequency', 'Warehouse Society', 'Afterglow Sessions']).' '.fake()->city();

        return [
            'organizer_id' => User::factory()->state(['role' => 'organizer']),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(6)),
            'description' => fake()->paragraphs(4, true),
            'location' => fake()->address(),
            'event_date' => fake()->dateTimeBetween('+1 week', '+8 months')->format('Y-m-d'),
            'start_time' => '20:00',
            'end_time' => '02:00',
            'ticket_price' => fake()->randomElement([590, 790, 990, 1290, 1590]),
            'total_tickets' => $total,
            'available_tickets' => $total,
            'cover_image' => null,
            'status' => 'published',
        ];
    }
}
