<?php

namespace Database\Factories;

use App\Models\Bus;
use App\Models\BusRoute;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BusSchedule>
 */
class BusScheduleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'bus_id' => Bus::factory(),
            'route_id' => BusRoute::factory(),
            'departure_time' => fake()->dateTime('now', 'Asia/Jakarta'),
            'price' => rand(20, 25) * 1000
        ];
    }
}
