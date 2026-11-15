<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Simcard;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Simcard>
 */
class SimcardFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'number' => fake()->unique()->numerify('07########'),
            'type' => fake()->randomElement(['Prepaid', 'Postpaid']),
            'status' => fake()->randomElement(['Active', 'Inactive']),
        ];
    }
}
