<?php

namespace Database\Factories;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Train>
 */
class TrainFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $class = ['economy', 'business', 'executive'];
        return [
            'name' => $name = ucwords(fake()->words(3, true)),
            'code' => (collect(explode(' ', $name))->map(fn($n) => str_split($n)[0])->implode('') .'-'. rand(111, 999)),
            'class' => $class[rand(0,2)],
            'max_passengers' => rand(5, 9) * 10 
        ];
    }
}
