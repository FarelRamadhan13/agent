<?php

namespace Database\Factories;

use App\Models\BusSchedule;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BusBooking>
 */
class BusBookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $payment = ['cash', 'e-money'];
        $person = rand(1,5);
        return [
            'user_id' => User::factory(),
            'schedule_id' => BusSchedule::factory(),
            'total_person' => $person,
            'payment_method' => $payment = $payment[rand(0,1)],
            'payment_status' => $payment == 'cash' ? 'paid' : 'pending',
            'status' => 'booked',
            'total_price' => 0,
        ];
    }

    public function configure()
    {
        return $this->afterCreating(function($booking) {
            $booking->update([
                'total_price' => $booking->schedule->price * $booking->total_person
            ]);
        });
    }
}