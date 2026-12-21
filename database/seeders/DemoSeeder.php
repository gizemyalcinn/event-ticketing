<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Category;
use App\Models\Event;
use App\Models\Role;
use App\Models\TicketType;
use App\Models\User;
use App\Models\Venue;
use Database\Factories\EventFactory;
use Database\Factories\VenueFactory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', RoleName::Admin->value)->first();
        $organizerRole = Role::where('name', RoleName::Organizer->value)->first();
        $attendeeRole = Role::where('name', RoleName::Attendee->value)->first();
        $categories = Category::all();

        $admin = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
        ]);
        $admin->roles()->attach($adminRole->id);

        $organizers = User::factory(3)->create();
        foreach ($organizers as $organizer) {
            $organizer->roles()->attach([$organizerRole->id, $attendeeRole->id]);
        }

        User::factory(10)->create()->each(
            fn(User $user) => $user->roles()->attach($attendeeRole->id)
        );

        // One of each demo venue, so every city in the filter has events.
        $venues = collect(VenueFactory::VENUES)->map(fn (array $v) => Venue::create([
            'name' => $v[0],
            'city' => $v[1],
            'address' => $v[2],
            'capacity' => fake()->randomElement([300, 600, 1200, 2500]),
        ]));

        // Each title is used once for a published event.
        $titles = collect(EventFactory::TITLES)->keys()->shuffle();

        foreach ($organizers as $organizer) {
            $owned = ['user_id' => $organizer->id];

            $published = collect(range(1, 6))->map(fn () => Event::factory()->create($owned + [
                'venue_id' => $venues->random()->id,
                'title' => $titles->pop(),
            ]));

            // A draft and a past event per organizer: they must not appear in the public list.
            $hidden = collect([
                Event::factory()->draft()->create($owned + ['venue_id' => $venues->random()->id]),
                Event::factory()->past()->create($owned + ['venue_id' => $venues->random()->id]),
            ]);

            $published->concat($hidden)->each(function (Event $event) use ($categories) {
                // Categories follow the title, so "Ebru Atölyesi" is a workshop, not a sports match.
                $names = EventFactory::TITLES[$event->title] ?? ['Konser'];
                $event->categories()->attach(
                    $categories->whereIn('name', $names)->pluck('id')
                );

                // One base price per event, so Öğrenci < Normal < VIP (₺25 steps, in kuruş).
                $base = fake()->numberBetween(8, 30) * 2500;
                $step = fn (float $amount) => (int) round($amount / 2500) * 2500;

                TicketType::factory(3)
                    ->state(new Sequence(
                        ['name' => 'Öğrenci', 'price' => $step($base * .6)],
                        ['name' => 'Normal', 'price' => $base],
                        ['name' => 'VIP', 'price' => $step($base * 2)],
                    ))
                    ->create(['event_id' => $event->id]);
            });
        }
    }
}