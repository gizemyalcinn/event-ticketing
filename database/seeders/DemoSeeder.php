<?php

namespace Database\Seeders;

use App\Enums\RoleName;
use App\Models\Category;
use App\Models\Event;
use App\Models\Role;
use App\Models\TicketType;
use App\Models\User;
use App\Models\Venue;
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

        $venues = Venue::factory(5)->create();

        foreach ($organizers as $organizer) {
            Event::factory(3)
                ->create([
                    'user_id' => $organizer->id,
                    'venue_id' => $venues->random()->id,
                ])
                ->each(function (Event $event) use ($categories) {
                    $event->categories()->attach(
                        $categories->random(rand(1, 2))->pluck('id')
                    );

                    TicketType::factory(3)
                        ->state(new Sequence(
                            ['name' => 'Normal'],
                            ['name' => 'VIP'],
                            ['name' => 'Öğrenci'],
                        ))
                        ->create(['event_id' => $event->id]);
                });
        }
    }
}