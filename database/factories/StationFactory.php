<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Station>
 */
class StationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = ucfirst(fake()->words(1, true));
        return [
            'name' => $name . ' Station',
            'code' => strtoupper(
                collect(str_split($name))->only([
                    0,
                    (int)((strlen($name) - 1) / 2),
                    strlen($name) - 1
                ])->implode('')
            ),
            'city' => $name . ' City'
        ];
    }
}
