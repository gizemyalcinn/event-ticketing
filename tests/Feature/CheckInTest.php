<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\RoleName;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use App\Services\CheckInService;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckInTest extends TestCase
{
    use RefreshDatabase;

    private User $organizer;

    private Event $event;

    private Ticket $ticket;

    protected function setUp(): void
    {
        parent::setUp();

        $this->organizer = User::factory()->withRole(RoleName::Organizer)->create();
        $this->event = Event::factory()->create(['user_id' => $this->organizer->id, 'starts_at' => now()->addDay()]);
        $this->ticket = $this->paidTicket($this->event);
    }

    private function paidTicket(Event $event): Ticket
    {
        $type = TicketType::factory()->create(['event_id' => $event->id, 'name' => 'VIP']);
        $orders = app(OrderService::class);
        $order = $orders->place(User::factory()->create(['name' => 'Ayşe Kaya']), $event, [$type->id => 1]);
        $orders->pay($order);

        return $order->orderItems->first()->tickets()->sole();
    }

    private function scan(string $code, ?User $as = null)
    {
        return $this->actingAs($as ?? $this->organizer)
            ->postJson(route('organizer.events.check-in.store', $this->event), ['code' => $code]);
    }

    public function test_a_valid_ticket_is_admitted_once(): void
    {
        $this->scan($this->ticket->code)->assertOk()
            ->assertJson(['result' => 'admitted', 'type' => 'VIP', 'holder' => 'Ayşe Kaya', 'counts' => ['in' => 1, 'total' => 1]]);
        $this->assertNotNull($this->ticket->fresh()->checked_in_at);

        $this->scan($this->ticket->code)->assertJson(['result' => 'already_used', 'counts' => ['in' => 1]]);
    }

    public function test_typed_codes_are_forgiving(): void
    {
        $sloppy = strtolower(str_replace('-', ' ', $this->ticket->code)); // "kcn abcd efgh"

        $this->scan($sloppy)->assertJson(['result' => 'admitted']);
        $this->assertSame($this->ticket->code, CheckInService::normalize(substr($this->ticket->code, 4)));
    }

    public function test_unknown_and_foreign_codes_are_refused(): void
    {
        $this->scan('KCN-AAAA-AAAA')->assertJson(['result' => 'not_found']);

        $other = $this->paidTicket(Event::factory()->create(['starts_at' => now()->addDay()]));
        $this->scan($other->code)->assertJson(['result' => 'wrong_event']);
        $this->assertNull($other->fresh()->checked_in_at);
    }

    public function test_cancelled_events_admit_nobody(): void
    {
        $this->event->update(['status' => EventStatus::Cancelled]);

        $this->scan($this->ticket->code)->assertJson(['result' => 'event_cancelled']);
        $this->assertNull($this->ticket->fresh()->checked_in_at);
    }

    public function test_only_the_owner_or_an_admin_can_scan(): void
    {
        $stranger = User::factory()->withRole(RoleName::Organizer)->create();
        $this->scan($this->ticket->code, $stranger)->assertForbidden();
        $this->actingAs(User::factory()->withRole(RoleName::Attendee)->create())
            ->get(route('organizer.events.check-in', $this->event))->assertForbidden();
        $this->assertNull($this->ticket->fresh()->checked_in_at);

        $admin = User::factory()->withRole(RoleName::Admin)->create();
        $this->scan($this->ticket->code, $admin)->assertJson(['result' => 'admitted']);
    }

    public function test_the_page_works_without_javascript(): void
    {
        $this->actingAs($this->organizer)->get(route('organizer.events.check-in', $this->event))
            ->assertOk()->assertSee('0 / 1');

        $this->actingAs($this->organizer)
            ->from(route('organizer.events.check-in', $this->event))
            ->post(route('organizer.events.check-in.store', $this->event), ['code' => $this->ticket->code])
            ->assertRedirect(route('organizer.events.check-in', $this->event));

        $this->actingAs($this->organizer)->get(route('organizer.events.check-in', $this->event))
            ->assertSee('1 / 1');
    }
}
