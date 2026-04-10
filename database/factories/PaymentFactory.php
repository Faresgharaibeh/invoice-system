<?php

namespace Database\Factories;

use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'invoice_id' => Invoice::query()->inRandomOrder()->value('id') ?? Invoice::factory(),
            'amount' => fake()->randomFloat(2, 20, 500),
            'payment_date' => fake()->date(),
            'payment_method' => fake()->randomElement(['Cash', 'Bank Transfer', 'Card']),
            'reference' => strtoupper(fake()->bothify('REF-####??')),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}