<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\OrderStatus;
use App\Enums\RoleName;
use App\Models\Category;
use App\Models\Event;
use App\Models\Order;
use App\Models\TicketType;
use App\Models\User;
use App\Models\Venue;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class OrganizerEventTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-21 12:00', 'Europe/Istanbul'));
        $this->organizer = User::factory()->withRole(RoleName::Organizer)->create();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function draft(array $attributes = []): Event
    {
        return Event::factory()->draft()->create($attributes + [
            'user_id' => $this->organizer->id,
            'starts_at' => now()->addDays(5),
            'ends_at' => now()->addDays(5)->addHours(2),
        ]);
    }

    private function buy(TicketType $type, int $quantity = 1): Order
    {
        return app(OrderService::class)->place(User::factory()->create(), $type->event, [$type->id => $quantity]);
    }

    // --- access -------------------------------------------------------------

    public function test_attendees_and_guests_cannot_enter_the_panel(): void
    {
        $this->get(route('organizer.events.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->withRole(RoleName::Attendee)->create())
            ->get(route('organizer.events.index'))->assertForbidden();
    }

    public function test_an_organizer_cannot_touch_someone_elses_event(): void
    {
        $other = User::factory()->withRole(RoleName::Organizer)->create();
        $event = $this->draft();
        $type = TicketType::factory()->create(['event_id' => $event->id]);

        $this->actingAs($other)->get(route('organizer.events.edit', $event))->assertForbidden();
        $this->actingAs($other)->post(route('organizer.events.publish', $event))->assertForbidden();
        $this->actingAs($other)->delete(route('organizer.events.ticket-types.destroy', [$event, $type]))->assertForbidden();
        $this->assertModelExists($type);
    }

    public function test_a_ticket_type_must_belong_to_the_event_in_the_url(): void
    {
        $mine = $this->draft();
        $foreign = TicketType::factory()->create(); // another organizer's event

        $this->actingAs($this->organizer)
            ->delete(route('organizer.events.ticket-types.destroy', [$mine, $foreign]))
            ->assertNotFound();
    }

    // --- create and edit ------------------------------------------------------

    public function test_creating_an_event_stores_a_draft_in_utc(): void
    {
        $venue = Venue::factory()->create();
        $concert = Category::create(['name' => 'Konser']);

        $this->actingAs($this->organizer)->post(route('organizer.events.store'), [
            'title' => 'Yeni Konser',
            'description' => 'Açıklama',
            'venue_id' => $venue->id,
            'starts_at' => '2026-12-30T20:30',
            'ends_at' => '2026-12-30T23:00',
            'categories' => [$concert->id],
        ])->assertRedirect();

        $event = Event::sole();
        $this->assertSame(EventStatus::Draft, $event->status);
        $this->assertSame($this->organizer->id, $event->user_id);
        $this->assertSame('2026-12-30 17:30:00', $event->starts_at->utc()->toDateTimeString()); // 20:30 Istanbul
        $this->assertTrue($event->categories->contains($concert));
    }

    public function test_event_form_validation(): void
    {
        $venue = Venue::factory()->create();

        $this->actingAs($this->organizer)->post(route('organizer.events.store'), [
            'title' => '',
            'venue_id' => $venue->id,
            'starts_at' => '2026-12-01T20:00', // in the past
            'ends_at' => '2026-11-30T20:00',
        ])->assertSessionHasErrors(['title', 'starts_at', 'ends_at']);

        $this->assertSame(0, Event::count());
    }

    public function test_editing_a_started_event_keeps_its_past_start(): void
    {
        $event = $this->draft(['starts_at' => now()->subHour(), 'ends_at' => now()->addHour()]);
        $local = $event->starts_at->timezone('Europe/Istanbul')->format('Y-m-d\TH:i');

        $this->actingAs($this->organizer)->put(route('organizer.events.update', $event), [
            'title' => 'Yeni ad',
            'venue_id' => $event->venue_id,
            'starts_at' => $local,
        ])->assertSessionHasNoErrors();

        $this->assertSame('Yeni ad', $event->fresh()->title);
    }

    // --- status -------------------------------------------------------------

    public function test_publishing_needs_a_ticket_type(): void
    {
        $event = $this->draft();

        $this->actingAs($this->organizer)->post(route('organizer.events.publish', $event))->assertSessionHasErrors('event');
        $this->assertSame(EventStatus::Draft, $event->fresh()->status);

        TicketType::factory()->create(['event_id' => $event->id]);
        $this->actingAs($this->organizer)->post(route('organizer.events.publish', $event))->assertSessionHasNoErrors();
        $this->assertSame(EventStatus::Published, $event->fresh()->status);
    }

    public function test_unpublish_only_while_nothing_is_sold(): void
    {
        $event = $this->draft(['status' => EventStatus::Published]);
        $type = TicketType::factory()->create(['event_id' => $event->id]);

        $order = $this->buy($type);
        $this->actingAs($this->organizer)->post(route('organizer.events.unpublish', $event))->assertSessionHasErrors('event');

        app(OrderService::class)->cancel($order);
        $this->actingAs($this->organizer)->post(route('organizer.events.unpublish', $event))->assertSessionHasNoErrors();
        $this->assertSame(EventStatus::Draft, $event->fresh()->status);
    }

    public function test_cancelling_closes_sales_and_unpaid_orders(): void
    {
        $event = $this->draft(['status' => EventStatus::Published]);
        $type = TicketType::factory()->create(['event_id' => $event->id]);
        $paid = $this->buy($type);
        app(OrderService::class)->pay($paid);
        $pending = $this->buy($type);

        $this->actingAs($this->organizer)->post(route('organizer.events.cancel', $event))->assertSessionHasNoErrors();

        $this->assertSame(EventStatus::Cancelled, $event->fresh()->status);
        $this->assertSame(OrderStatus::Cancelled, $pending->fresh()->status);
        $this->assertSame(OrderStatus::Paid, $paid->fresh()->status); // buyers keep paid tickets
    }

    public function test_a_pending_order_cannot_be_paid_after_the_event_is_cancelled(): void
    {
        $event = $this->draft(['status' => EventStatus::Published]);
        $type = TicketType::factory()->create(['event_id' => $event->id]);
        $order = $this->buy($type);

        $event->update(['status' => EventStatus::Cancelled]); // cancelled without the lifecycle

        $this->expectException(ValidationException::class);
        app(OrderService::class)->pay($order);
    }

    public function test_only_drafts_without_orders_can_be_deleted(): void
    {
        $draft = $this->draft();
        TicketType::factory()->create(['event_id' => $draft->id]);

        $this->actingAs($this->organizer)->delete(route('organizer.events.destroy', $draft))
            ->assertRedirect(route('organizer.events.index'));
        $this->assertModelMissing($draft);

        $sold = $this->draft(['status' => EventStatus::Published]);
        $this->buy(TicketType::factory()->create(['event_id' => $sold->id]));
        $this->actingAs($this->organizer)->delete(route('organizer.events.destroy', $sold))->assertSessionHasErrors('event');
        $this->assertModelExists($sold);
    }

    // --- ticket types -------------------------------------------------------

    public function test_ticket_type_price_is_typed_in_lira(): void
    {
        $event = $this->draft();

        $this->actingAs($this->organizer)->post(route('organizer.events.ticket-types.store', $event), [
            'name' => 'Normal', 'price' => '1.250,50', 'quantity' => 100,
        ])->assertSessionHasNoErrors();

        $this->assertSame(125050, TicketType::sole()->price);
    }

    public function test_ticket_type_names_are_unique_per_event(): void
    {
        $event = $this->draft();
        TicketType::factory()->create(['event_id' => $event->id, 'name' => 'VIP']);
        TicketType::factory()->create(['name' => 'Normal']); // another event: no clash

        $this->actingAs($this->organizer)->post(route('organizer.events.ticket-types.store', $event), [
            'name' => 'VIP', 'price' => '100', 'quantity' => 10,
        ])->assertSessionHasErrors('name', null, 'newType');

        $this->actingAs($this->organizer)->post(route('organizer.events.ticket-types.store', $event), [
            'name' => 'Normal', 'price' => '100', 'quantity' => 10,
        ])->assertSessionHasNoErrors();
    }

    public function test_quantity_cannot_drop_below_sold_and_sold_types_stay(): void
    {
        $event = $this->draft(['status' => EventStatus::Published]);
        $type = TicketType::factory()->create(['event_id' => $event->id, 'name' => 'Normal', 'quantity' => 10]);
        $this->buy($type, 4);

        $update = fn (int $q) => $this->actingAs($this->organizer)->put(
            route('organizer.events.ticket-types.update', [$event, $type]),
            ['name' => 'Normal', 'price' => '300', 'quantity' => $q]);

        $update(3)->assertSessionHasErrors('quantity', null, 'type'.$type->id);
        $update(4)->assertSessionHasNoErrors();
        $this->assertSame(4, $type->fresh()->quantity);

        $this->actingAs($this->organizer)->delete(route('organizer.events.ticket-types.destroy', [$event, $type]))
            ->assertSessionHasErrors('event');
        $this->assertModelExists($type);
    }

    // --- pages ----------------------------------------------------------------

    public function test_my_events_lists_only_own_events_with_sales(): void
    {
        $mine = $this->draft(['title' => 'Benim Konserim', 'status' => EventStatus::Published]);
        $type = TicketType::factory()->create(['event_id' => $mine->id, 'quantity' => 10, 'price' => 20000]);
        app(OrderService::class)->pay($this->buy($type, 3));
        $this->draft(['title' => 'Başkasının', 'user_id' => User::factory()->withRole(RoleName::Organizer)->create()->id]);

        $this->actingAs($this->organizer)->get(route('organizer.events.index'))
            ->assertOk()
            ->assertSee('Benim Konserim')
            ->assertSee('3 / 10')
            ->assertSee('₺600')
            ->assertDontSee('Başkasının');
    }

    public function test_edit_page_shows_form_types_and_status_actions(): void
    {
        $event = $this->draft(['title' => 'Taslak Etkinlik']);
        TicketType::factory()->create(['event_id' => $event->id, 'name' => 'Normal', 'price' => 125050]);

        $this->actingAs($this->organizer)->get(route('organizer.events.edit', $event))
            ->assertOk()
            ->assertSee('value="Taslak Etkinlik"', false)
            ->assertSee('value="1.250,50"', false)
            ->assertSee('Yayınla')
            ->assertSee('Taslağı sil');

        $this->actingAs($this->organizer)->get(route('organizer.events.create'))->assertOk()->assertSee('Taslağı kaydet');
    }
}
