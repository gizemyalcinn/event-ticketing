<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\OrderStatus;
use App\Enums\RoleName;
use App\Models\Event;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class EventDetailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Monday 21 December 2026, 12:00 in Istanbul.
        Carbon::setTestNow(Carbon::parse('2026-12-21 12:00', 'Europe/Istanbul'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function event(array $attributes = []): Event
    {
        $start = Carbon::parse('2026-12-26 20:30', 'Europe/Istanbul')->utc();

        return Event::factory()->create($attributes + [
            'title' => 'Gece Konseri',
            'description' => "İlk satır.\nİkinci satır <b>kalın değil</b>",
            'starts_at' => $start,
            'ends_at' => $start->copy()->addHours(3),
        ]);
    }

    /** Puts $quantity tickets of $type into one order with the given status. */
    private function sell(TicketType $type, int $quantity, OrderStatus $status = OrderStatus::Paid): void
    {
        $order = Order::create([
            'user_id' => User::factory()->create()->id,
            'status' => $status,
            'total_amount' => $type->price * $quantity,
        ]);

        OrderItem::create([
            'order_id' => $order->id,
            'ticket_type_id' => $type->id,
            'quantity' => $quantity,
            'unit_price' => $type->price,
        ]);
    }

    public function test_guest_sees_a_published_event_in_istanbul_time(): void
    {
        $event = $this->event();

        $this->get(route('events.show', $event))
            ->assertOk()
            ->assertSee('Gece Konseri')
            ->assertSee('20:30')
            ->assertSee('23:30')
            ->assertSee($event->venue->name)
            ->assertSee('E-'.str_pad($event->id, 4, '0', STR_PAD_LEFT));
    }

    public function test_description_keeps_line_breaks_and_escapes_html(): void
    {
        $event = $this->event();

        $this->get(route('events.show', $event))
            ->assertSee('İlk satır.<br />', false)
            ->assertSee('&lt;b&gt;kalın değil&lt;/b&gt;', false);
    }

    public function test_list_rows_link_to_the_detail_page(): void
    {
        $event = $this->event();

        $this->get('/')->assertSee(route('events.show', $event));
    }

    public function test_drafts_and_cancelled_events_are_not_found_for_others(): void
    {
        $draft = $this->event(['status' => EventStatus::Draft]);
        $cancelled = $this->event(['status' => EventStatus::Cancelled]);
        $stranger = User::factory()->withRole(RoleName::Organizer)->create();

        $this->get(route('events.show', $draft))->assertNotFound();
        $this->get(route('events.show', $cancelled))->assertNotFound();
        $this->actingAs($stranger)->get(route('events.show', $draft))->assertNotFound();
    }

    public function test_owner_and_admin_preview_a_draft_with_a_banner(): void
    {
        $owner = User::factory()->withRole(RoleName::Organizer)->create();
        $admin = User::factory()->withRole(RoleName::Admin)->create();
        $draft = $this->event(['status' => EventStatus::Draft, 'user_id' => $owner->id]);

        TicketType::factory()->create(['event_id' => $draft->id]);

        $this->actingAs($owner)->get(route('events.show', $draft))->assertOk()->assertSee('Taslak')
            ->assertSee('Satış, etkinlik yayınlandığında açılır.')
            ->assertDontSee('Siparişe devam et');
        $this->actingAs($admin)->get(route('events.show', $draft))->assertOk()->assertSee('Taslak');
    }

    public function test_remaining_counts_ignore_cancelled_orders(): void
    {
        $event = $this->event();
        $normal = TicketType::factory()->create(['event_id' => $event->id, 'name' => 'Normal', 'quantity' => 100, 'price' => 45000]);
        $vip = TicketType::factory()->create(['event_id' => $event->id, 'name' => 'VIP', 'quantity' => 10, 'price' => 90000]);
        $student = TicketType::factory()->create(['event_id' => $event->id, 'name' => 'Öğrenci', 'quantity' => 50, 'price' => 20000]);

        $this->sell($normal, 30);
        $this->sell($normal, 10, OrderStatus::Pending);    // held, counts as taken
        $this->sell($normal, 25, OrderStatus::Cancelled);  // released, does not count
        $this->sell($vip, 10);
        $this->sell($student, 42);

        $this->get(route('events.show', $event))
            ->assertSee('Kalan 60')
            ->assertSee('Tükendi')
            ->assertSee('Son 8 bilet')
            ->assertSee('₺450');
    }

    public function test_sale_and_ended_notes(): void
    {
        $upcoming = $this->event();
        TicketType::factory()->create(['event_id' => $upcoming->id]);

        $past = $this->event([
            'starts_at' => Carbon::parse('2026-12-01 20:00', 'Europe/Istanbul')->utc(),
            'ends_at' => Carbon::parse('2026-12-01 22:00', 'Europe/Istanbul')->utc(),
        ]);
        TicketType::factory()->create(['event_id' => $past->id]);

        $empty = $this->event();

        $this->get(route('events.show', $upcoming))->assertSee('Bilet almak için giriş yap');
        $this->get(route('events.show', $past))->assertSee('Bu etkinlik sona erdi.');
        $this->get(route('events.show', $empty))->assertSee('Henüz bilet türü yok.');
    }

    public function test_cancelled_event_shows_no_sale_and_no_stock_urgency(): void
    {
        $owner = User::factory()->withRole(RoleName::Organizer)->create();
        $event = $this->event(['status' => EventStatus::Cancelled, 'user_id' => $owner->id]);
        $type = TicketType::factory()->create(['event_id' => $event->id, 'quantity' => 10]);
        $this->sell($type, 5);

        $this->actingAs($owner)->get(route('events.show', $event))
            ->assertSee('Bu etkinlik iptal edildi; bilet satılmıyor.')
            ->assertDontSee('Siparişe devam et')
            ->assertDontSee('Son 5 bilet');
    }

    public function test_unknown_event_is_not_found(): void
    {
        $this->get('/events/999')->assertNotFound();
    }

    public function test_fully_sold_out_event_offers_no_order_button(): void
    {
        $event = $this->event();
        $type = TicketType::factory()->create(['event_id' => $event->id, 'quantity' => 2]);
        $this->sell($type, 2);

        $this->actingAs(User::factory()->create())->get(route('events.show', $event))
            ->assertSee('Tüm biletler tükendi.')
            ->assertDontSee('Siparişe devam et');
    }
}
