<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\RoleName;
use App\Models\Event;
use App\Models\Role;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    private Event $event;

    private TicketType $type;

    protected function setUp(): void
    {
        parent::setUp();

        $this->event = Event::factory()->create(['title' => 'API Konseri', 'starts_at' => now()->addWeek(), 'ends_at' => null]);
        $this->type = TicketType::factory()->create(['event_id' => $this->event->id, 'name' => 'Normal', 'price' => 45000, 'quantity' => 5]);
    }

    // --- tokens -------------------------------------------------------------

    public function test_a_token_is_issued_for_valid_credentials_and_works(): void
    {
        $user = User::factory()->create(['email' => 'ayse@example.test', 'password' => 'secret-pass']);

        $this->postJson('/api/tokens', ['email' => 'ayse@example.test', 'password' => 'wrong', 'device_name' => 'test'])
            ->assertStatus(422)->assertJsonValidationErrors('email');

        $token = $this->postJson('/api/tokens', ['email' => 'ayse@example.test', 'password' => 'secret-pass', 'device_name' => 'test'])
            ->assertCreated()->assertJsonPath('token_type', 'Bearer')->json('token');

        $this->withToken($token)->getJson('/api/tickets')->assertOk();

        $this->withToken($token)->deleteJson('/api/tokens/current')->assertNoContent();
        $this->assertSame(0, $user->tokens()->count());
    }

    public function test_protected_routes_answer_401_json_without_a_token(): void
    {
        // No Accept header: the API still answers in JSON, never with a redirect to the login page.
        $this->post('/api/events/'.$this->event->id.'/orders', [])->assertUnauthorized()->assertJson(['message' => 'Unauthenticated.']);
    }

    // --- events -------------------------------------------------------------

    public function test_events_are_listed_publicly_with_prices_in_kurus(): void
    {
        Event::factory()->draft()->create(['title' => 'Gizli Taslak', 'starts_at' => now()->addWeek()]);

        $this->getJson('/api/events')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'API Konseri')
            ->assertJsonPath('data.0.price_from', 45000)
            ->assertJsonMissing(['title' => 'Gizli Taslak'])
            ->assertJsonStructure(['data' => [['id', 'title', 'starts_at', 'venue' => ['city'], 'categories']], 'links', 'meta']);
    }

    public function test_event_detail_shows_remaining_and_hides_drafts(): void
    {
        $this->getJson('/api/events/'.$this->event->id)
            ->assertOk()
            ->assertJsonPath('data.ticket_types.0.remaining', 5)
            ->assertJsonPath('data.ticket_types.0.currency', 'TRY');

        $draft = Event::factory()->draft()->create();
        $this->getJson('/api/events/'.$draft->id)->assertNotFound();

        Sanctum::actingAs($draft->user);
        $this->getJson('/api/events/'.$draft->id)->assertOk();
    }

    // --- buying -------------------------------------------------------------

    public function test_the_whole_purchase_flow(): void
    {
        $buyer = User::factory()->create();
        Sanctum::actingAs($buyer);

        $order = $this->postJson("/api/events/{$this->event->id}/orders", ['quantities' => [$this->type->id => 2]])
            ->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.total', 90000)
            ->json('data');
        $this->assertNotNull($order['hold_expires_at']);

        $this->postJson("/api/orders/{$order['id']}/pay")
            ->assertOk()
            ->assertJsonPath('data.status', 'paid')
            ->assertJsonCount(2, 'data.tickets');

        $this->postJson("/api/orders/{$order['id']}/pay")->assertStatus(422); // no double pay

        $this->getJson('/api/tickets')->assertOk()->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.event.title', 'API Konseri');
        $this->getJson('/api/orders')->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_overselling_is_refused_with_422(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/events/{$this->event->id}/orders", ['quantities' => [$this->type->id => 6]])
            ->assertStatus(422)->assertJsonValidationErrors("quantities.{$this->type->id}");
    }

    public function test_orders_are_private(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $id = $this->postJson("/api/events/{$this->event->id}/orders", ['quantities' => [$this->type->id => 1]])->json('data.id');

        Sanctum::actingAs(User::factory()->create());
        $this->getJson("/api/orders/{$id}")->assertForbidden();
        $this->postJson("/api/orders/{$id}/pay")->assertForbidden();
    }

    // --- check-in -----------------------------------------------------------

    public function test_the_organizer_checks_tickets_in_over_the_api(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $id = $this->postJson("/api/events/{$this->event->id}/orders", ['quantities' => [$this->type->id => 1]])->json('data.id');
        $code = $this->postJson("/api/orders/{$id}/pay")->json('data.tickets.0.code');

        // An attendee cannot scan.
        $this->postJson("/api/events/{$this->event->id}/check-in", ['code' => $code])->assertForbidden();

        $organizer = $this->event->user;
        $organizer->roles()->attach(Role::firstOrCreate(['name' => RoleName::Organizer->value]));
        Sanctum::actingAs($organizer->fresh());

        $this->postJson("/api/events/{$this->event->id}/check-in", ['code' => strtolower($code)])
            ->assertOk()->assertJson(['result' => 'admitted', 'admitted' => true, 'counts' => ['in' => 1, 'total' => 1]]);
        $this->postJson("/api/events/{$this->event->id}/check-in", ['code' => $code])
            ->assertOk()->assertJson(['result' => 'already_used', 'admitted' => false]);
    }

    public function test_cancelled_event_shows_as_not_on_sale(): void
    {
        $this->event->update(['status' => EventStatus::Cancelled]);

        $this->getJson('/api/events/'.$this->event->id)->assertNotFound(); // hidden like a draft
    }
}
