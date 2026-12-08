<?php

namespace Database\Factories;

use App\Models\Event;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Enums\EventStatus; 
use App\Models\User; 
use App\Models\Venue; 
use Illuminate\Support\Carbon;
/**
 * @extends Factory<Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'venue_id' => Venue::factory(),
            'title' => fake()->sentence(3),
            'description' => fake()->paragraph(),
            'cover_image' => null,
            'starts_at' => fake()->dateTimeBetween('+1 week', '+3 months'),
            'ends_at' => fn(array $attributes) => Carbon::instance($attributes['starts_at'])->addHours(3),
            'status' => EventStatus::Published,
        ];
    }
}
