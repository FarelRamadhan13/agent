<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\PlnNominal>
 */
class PlnNominalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $rand = rand(10,50);
        return [
            'name' => 'Token ' . $rand . 'K',
            'nominal' => $nominal = $rand * 1000,
            'price' => $nominal + 3000
        ];
    }
}
