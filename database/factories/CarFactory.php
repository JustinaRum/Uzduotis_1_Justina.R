<?php

namespace Database\Factories;

use App\Models\Owner;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarFactory extends Factory
{
    public function definition(): array
    {
        $brands = [
            'Audi',
            'BMW',
            'Mercedes',
            'Toyota',
            'Volkswagen',
            'Volvo',
            'Ford',
            'Honda'
        ];

        $models = [
            'A4',
            'X5',
            'C220',
            'Corolla',
            'Golf',
            'XC60',
            'Focus',
            'Civic'
        ];

        return [
            'reg_number' => strtoupper(fake()->bothify('???###')),
            'brand' => fake()->randomElement($brands),
            'model' => fake()->randomElement($models),
            'owner_id' => Owner::factory(),
        ];
    }
}
