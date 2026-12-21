<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\OrderStatus;
use App\Enums\RoleName;
use App\Models\Event;
use App\Models\Order;
use App\Models\Ticket;
use App\Models\TicketType;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    private Event $event;

    private TicketType $normal;

    private TicketType $vip;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-21 12:00', 'Europe/Istanbul'));

        $this->event = Event::factory()->create([
            'starts_at' => now()->addDays(5),
            'ends_at' => now()->addDays(5)->addHours(2),
        ]);
        $this->normal = TicketType::factory()->create(['event_id' => $this->event->id, 'name' => 'Normal', 'price' => 45000, 'quantity' => 5]);
        $this->vip = TicketType::factory()->create(['event_id' => $this->event->id, 'name' => 'VIP', 'price' => 90000, 'quantity' => 2]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    private function place(array $quantities, ?User $user = null): Order
    {
        return app(OrderService::class)->place($user ?? User::factory()->create(), $this->event, $quantities);
    }

    private function remaining(TicketType $type): int
    {
        return TicketType::withSold()->find($type->id)->remaining();
    }

    // --- placing -----------------------------------------------------------

    public function test_guest_is_sent_to_login(): void
    {
        $this->post(route('orders.store', $this->event), ['quantities' => [$this->normal->id => 1]])
            ->assertRedirect(route('login'));
    }

    public function test_placing_an_order_holds_stock_and_copies_prices(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('orders.store', $this->event), [
            'quantities' => [$this->normal->id => 2, $this->vip->id => 1],
        ]);

        $order = Order::sole();
        $response->assertRedirect(route('orders.show', $order));
        $this->assertSame(OrderStatus::Pending, $order->status);
        $this->assertSame(2 * 45000 + 90000, $order->total_amount);
        $this->assertSame(3, $this->remaining($this->normal));
        $this->assertSame(1, $this->remaining($this->vip));

        // A later price change does not touch the order.
        $this->normal->update(['price' => 99900]);
        $this->assertSame(45000, $order->orderItems()->where('ticket_type_id', $this->normal->id)->value('unit_price'));
    }

    public function test_cannot_buy_more_than_is_left(): void
    {
        $this->place([$this->vip->id => 2]);

        try {
            $this->place([$this->vip->id => 1]);
            $this->fail('Sold-out ticket type was sold again.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey("quantities.{$this->vip->id}", $e->errors());
        }

        $this->assertSame(1, Order::count());
    }

    public function test_a_failed_line_rolls_back_the_whole_order(): void
    {
        $this->expectException(ValidationException::class);

        try {
            $this->place([$this->normal->id => 1, $this->vip->id => 3]); // VIP has only 2
        } finally {
            $this->assertSame(0, Order::count());
            $this->assertSame(5, $this->remaining($this->normal));
        }
    }

    public function test_rejects_empty_foreign_and_oversized_choices(): void
    {
        $user = User::factory()->create();
        $other = TicketType::factory()->create(); // belongs to another event

        $this->actingAs($user)->post(route('orders.store', $this->event), ['quantities' => [$this->normal->id => 0]])
            ->assertSessionHasErrors('quantities');
        $this->actingAs($user)->post(route('orders.store', $this->event), ['quantities' => [$other->id => 1]])
            ->assertSessionHasErrors('quantities');
        $this->actingAs($user)->post(route('orders.store', $this->event), ['quantities' => [$this->normal->id => 11]])
            ->assertSessionHasErrors("quantities.{$this->normal->id}");

        $this->assertSame(0, Order::count());
    }

    public function test_cannot_order_for_events_not_on_sale(): void
    {
        $this->event->update(['status' => EventStatus::Cancelled]);

        $this->expectException(ValidationException::class);
        $this->place([$this->normal->id => 1]);
    }

    // --- the hold -----------------------------------------------------------

    public function test_unpaid_order_releases_tickets_after_the_hold(): void
    {
        $this->place([$this->vip->id => 2]);
        $this->assertSame(0, $this->remaining($this->vip));

        $this->travel(Order::HOLD_MINUTES + 1)->minutes();

        $this->assertSame(2, $this->remaining($this->vip));
        $this->place([$this->vip->id => 2]); // someone else can buy them now

        $this->assertSame(1, app(OrderService::class)->expireStale());
        $this->assertSame(1, Order::where('status', OrderStatus::Cancelled)->count());
    }

    // --- paying and cancelling ------------------------------------------------

    public function test_paying_issues_one_unique_ticket_per_seat(): void
    {
        $user = User::factory()->create();
        $order = $this->place([$this->normal->id => 3, $this->vip->id => 1], $user);

        $this->actingAs($user)->post(route('orders.pay', $order))->assertRedirect(route('tickets.index'));

        $this->assertSame(OrderStatus::Paid, $order->fresh()->status);
        $this->assertSame(4, Ticket::count());
        $this->assertSame(4, Ticket::distinct()->count('code'));
        $this->assertMatchesRegularExpression('/^KCN-[A-Z2-9]{4}-[A-Z2-9]{4}$/', Ticket::first()->code);
    }

    public function test_an_order_cannot_be_paid_twice(): void
    {
        $user = User::factory()->create();
        $order = $this->place([$this->normal->id => 2], $user);

        $this->actingAs($user)->post(route('orders.pay', $order));
        $this->actingAs($user)->post(route('orders.pay', $order))->assertSessionHasErrors('order');

        $this->assertSame(2, Ticket::count());
    }

    public function test_an_expired_order_cannot_be_paid(): void
    {
        $user = User::factory()->create();
        $order = $this->place([$this->normal->id => 1], $user);

        $this->travel(Order::HOLD_MINUTES + 1)->minutes();

        $this->actingAs($user)->post(route('orders.pay', $order))->assertSessionHasErrors('order');
        $this->assertSame(0, Ticket::count());
    }

    public function test_cancelling_returns_tickets_to_sale(): void
    {
        $user = User::factory()->create();
        $order = $this->place([$this->vip->id => 2], $user);

        $this->actingAs($user)->post(route('orders.cancel', $order))->assertRedirect(route('events.show', $this->event));

        $this->assertSame(OrderStatus::Cancelled, $order->fresh()->status);
        $this->assertSame(2, $this->remaining($this->vip));
    }

    public function test_only_the_buyer_can_pay_or_cancel(): void
    {
        $order = $this->place([$this->normal->id => 1]);
        $stranger = User::factory()->create();

        $this->actingAs($stranger)->post(route('orders.pay', $order))->assertForbidden();
        $this->actingAs($stranger)->post(route('orders.cancel', $order))->assertForbidden();
        $this->actingAs($stranger)->get(route('orders.show', $order))->assertForbidden();
        $this->assertSame(OrderStatus::Pending, $order->fresh()->status);
    }

    // --- pages ------------------------------------------------------------------

    public function test_order_page_shows_the_bill_and_the_demo_payment(): void
    {
        $user = User::factory()->create();
        $order = $this->place([$this->normal->id => 2], $user);

        $this->actingAs($user)->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('₺900')
            ->assertSee('demo')
            ->assertSee('Siparişi iptal et');
    }

    public function test_my_tickets_lists_codes_with_qr_codes(): void
    {
        $user = User::factory()->create();
        $order = $this->place([$this->normal->id => 2], $user);
        app(OrderService::class)->pay($order);
        $this->place([$this->vip->id => 1], $user); // unpaid: not a ticket yet

        $response = $this->actingAs($user)->get(route('tickets.index'))->assertOk();

        foreach (Ticket::pluck('code') as $code) {
            $response->assertSee($code);
        }
        $response->assertSee('<svg', false)->assertDontSee('VIP');
    }

    public function test_my_tickets_shows_only_my_own(): void
    {
        $order = $this->place([$this->normal->id => 1]);
        app(OrderService::class)->pay($order);

        $this->actingAs(User::factory()->create())->get(route('tickets.index'))
            ->assertOk()
            ->assertDontSee(Ticket::first()->code)
            ->assertSee('Yaklaşan bir biletin yok.');
    }

    public function test_signing_in_from_an_event_returns_to_it(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        $this->get(route('events.show', $this->event));
        $this->post(route('login'), ['email' => $user->email, 'password' => 'secret-pass'])
            ->assertRedirect(route('events.show', $this->event));
    }

    public function test_admin_sees_a_pending_order_read_only(): void
    {
        $order = $this->place([$this->normal->id => 1]);
        $admin = User::factory()->withRole(RoleName::Admin)->create();

        $this->actingAs($admin)->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee('Ödeme bekleniyor')
            ->assertDontSee('iptal edildi')
            ->assertDontSee('öde (demo)');
    }

    public function test_draft_events_cannot_be_ordered(): void
    {
        $this->event->update(['status' => EventStatus::Draft]);

        $this->expectException(ValidationException::class);
        $this->place([$this->normal->id => 1]);
    }
}
