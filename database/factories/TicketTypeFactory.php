<?php

namespace Database\Factories;

use App\Models\TicketType;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Event;

/**
 * @extends Factory<TicketType>
 */
class TicketTypeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'name' => fake()->randomElement(['Normal', 'VIP', 'Öğrenci']),
            'price' => fake()->numberBetween(6, 40) * 2500, // ₺150 to ₺1000 in ₺25 steps, stored in kuruş
            'quantity' => fake()->numberBetween(50, 500),
        ];
    }
}
