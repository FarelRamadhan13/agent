<?php

namespace Database\Factories;

use App\Models\Provider;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\DataPackage>
 */
class DataPackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $quota = rand(1,10) . 'GB';
        return [
            'provider_id' => Provider::factory(),
            'name' => fake()->name() . $quota,
            'quota' => $quota,
            'validity_period' => rand(1, 30) . ' day',
            'description' => fake()->sentences(2, true) . ' ' .$quota,
            'price' => rand(1, 5) * 10000
        ];
    }
}
