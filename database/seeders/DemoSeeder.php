<?php

namespace Database\Seeders;

use App\Enums\EventStatus;
use App\Enums\OrderStatus;
use App\Enums\RoleName;
use App\Models\Category;
use App\Models\Event;
use App\Models\Order;
use App\Models\Role;
use App\Models\TicketType;
use App\Models\User;
use App\Models\Venue;
use App\Services\OrderService;
use Database\Factories\EventFactory;
use Database\Factories\VenueFactory;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;
use Illuminate\Validation\ValidationException;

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
            fn (User $user) => $user->roles()->attach($attendeeRole->id)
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

        $this->sellTickets();
    }

    /**
     * Sales go through the same OrderService the site uses, so the demo shows real remaining
     * counts, a nearly gone and a sold-out ticket type, and tickets for the demo attendee.
     */
    private function sellTickets(): void
    {
        $orders = app(OrderService::class);
        $buy = fn (User $buyer, Event $event, TicketType $type, int $n) => $orders->pay($orders->place($buyer, $event, [$type->id => $n]));

        // Plain attendees, in id order: the first one is who the demo "attendee" button signs in as.
        $attendees = User::whereHas('roles', fn ($q) => $q->where('name', RoleName::Attendee->value))
            ->whereDoesntHave('roles', fn ($q) => $q->whereIn('name', [RoleName::Admin->value, RoleName::Organizer->value]))
            ->orderBy('id')
            ->get();
        $demoAttendee = $attendees->shift();

        $upcoming = Event::where('status', EventStatus::Published)
            ->where('starts_at', '>', now())
            ->with('ticketTypes')
            ->orderBy('starts_at')
            ->get();

        // Scarcity on the two nearest events: VIP nearly gone on one, sold out on the other.
        [$first, $second] = [$upcoming[0], $upcoming[1]];
        $first->ticketTypes->firstWhere('name', 'VIP')->update(['quantity' => 8]);
        $second->ticketTypes->firstWhere('name', 'VIP')->update(['quantity' => 4]);
        $buy($attendees[0], $first, $first->ticketTypes->firstWhere('name', 'VIP'), 5);
        $buy($attendees[1], $second, $second->ticketTypes->firstWhere('name', 'VIP'), 4);

        // The demo attendee holds two Normal tickets for each of the two nearest events.
        foreach ([$first, $second] as $event) {
            $buy($demoAttendee, $event, $event->ticketTypes->firstWhere('name', 'Normal'), 2);
        }

        // Everyone else buys a few tickets here and there.
        foreach ($upcoming as $event) {
            foreach ($attendees->random(3) as $buyer) {
                try {
                    $buy($buyer, $event, $event->ticketTypes->random(), rand(1, 4));
                } catch (ValidationException) {
                    // That type is sold out: skip, as a real buyer would.
                }
            }
        }

        // Spread the demo sales over the last 30 days (daytime, Turkish time), so the sales report
        // has a history to show. Order times move with the payment; tickets stay as they are.
        Order::where('status', OrderStatus::Paid)->each(function (Order $order) {
            $paidAt = now('Europe/Istanbul')->subDays(rand(0, 29))->setTime(rand(9, 22), rand(0, 59));
            if ($paidAt->isFuture()) {
                $paidAt = now()->subMinutes(rand(5, 120));
            }

            $paidAt = $paidAt->utc(); // timestamps are stored in UTC
            $order->forceFill(['paid_at' => $paidAt, 'created_at' => $paidAt->copy()->subMinutes(rand(1, 10))])->save();
        });
    }
}
