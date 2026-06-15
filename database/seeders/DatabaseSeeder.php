<?php

namespace Database\Seeders;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Category;
use App\Models\Event;
use App\Models\Payment;
use App\Models\User;
use App\Services\TicketIssuer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::factory()->create([
            'name' => 'Lone Digger Admin',
            'email' => 'admin@lonedigger.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        $organizer = User::factory()->create([
            'name' => 'Demo Organizer',
            'email' => 'organizer@lonedigger.test',
            'password' => Hash::make('password'),
            'role' => 'organizer',
        ]);

        User::factory()->create([
            'name' => 'Demo Customer',
            'email' => 'customer@lonedigger.test',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        User::factory()->count(47)->create();

        collect(['Club Night', 'Concert', 'Techno', 'House', 'Jazz', 'Hip Hop', 'Festival', 'Rooftop', 'Pool Party', 'After Hours'])
            ->each(fn ($name) => Category::firstOrCreate(['name' => $name]));

        Event::factory()->count(20)->create([
            'organizer_id' => $organizer->id,
            'category_id' => fn () => Category::inRandomOrder()->value('id'),
        ]);

        Booking::factory()->count(100)->create([
            'user_id' => fn () => User::where('role', 'customer')->inRandomOrder()->value('id'),
            'event_id' => fn () => Event::inRandomOrder()->value('id'),
        ])->each(function (Booking $booking) use ($admin): void {
            if ($booking->payment_status !== PaymentStatus::Pending) {
                Payment::create([
                    'booking_id' => $booking->id,
                    'slip_image' => 'payment-slips/demo.png',
                    'amount' => $booking->total_price,
                    'payment_date' => now()->subDays(rand(1, 15)),
                    'status' => $booking->payment_status,
                ]);
            }

            if ($booking->payment_status === PaymentStatus::Approved) {
                $booking->update(['booking_status' => BookingStatus::Confirmed]);
                app(TicketIssuer::class)->issueFor($booking);
            }
        });
    }
}
