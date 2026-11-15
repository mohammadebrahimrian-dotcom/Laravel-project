<?php

namespace Database\Factories;

use App\Models\Billing;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Billing>
 */
class BillingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'customer_id' => Customer::factory(),
            'customer_name' => fake()->name(),
            'amount' => fake()->randomFloat(2, 10, 5000),
            'status' => fake()->randomElement(['Pending', 'Paid', 'Overdue']),
            'due_date' => fake()->dateTimeBetween('-30 days', '+30 days')->format('Y-m-d'),
        ];
    }
}
