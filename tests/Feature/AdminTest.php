<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\Event;
use App\Models\Order;
use App\Models\TicketType;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-21 12:00', 'Europe/Istanbul'));
        $this->admin = User::factory()->withRole(RoleName::Admin)->create();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    /** A paid order of $quantity tickets at $price kuruş, paid at $paidAt (Istanbul time). */
    private function sale(TicketType $type, int $quantity, string $paidAt): Order
    {
        $orders = app(OrderService::class);
        $order = $orders->place(User::factory()->create(), $type->event, [$type->id => $quantity]);
        $orders->pay($order);
        // Stored in UTC like every timestamp; Eloquent writes the wall time it is given.
        $order->update(['paid_at' => Carbon::parse($paidAt, 'Europe/Istanbul')->utc()]);

        return $order;
    }

    private function roles(User $user, array $roles)
    {
        return $this->actingAs($this->admin)->put(route('admin.users.roles', $user), ['roles' => $roles]);
    }

    // --- access -------------------------------------------------------------

    public function test_only_admins_reach_the_panel(): void
    {
        foreach ([RoleName::Attendee, RoleName::Organizer] as $role) {
            $user = User::factory()->withRole($role)->create();
            $this->actingAs($user)->get(route('admin.users.index'))->assertForbidden();
            $this->actingAs($user)->get(route('admin.reports.index'))->assertForbidden();
        }

        $this->actingAs($this->admin)->get(route('admin.users.index'))->assertOk();
    }

    // --- users and roles ----------------------------------------------------

    public function test_users_can_be_searched(): void
    {
        User::factory()->create(['name' => 'Zeynep Arslan', 'email' => 'zeynep@example.test']);
        User::factory()->create(['name' => 'Mehmet Demir']);

        $this->actingAs($this->admin)->get(route('admin.users.index', ['q' => 'ZEYNEP']))
            ->assertOk()->assertSee('Zeynep Arslan')->assertDontSee('Mehmet Demir');
    }

    public function test_an_admin_can_grant_and_revoke_the_organizer_role(): void
    {
        $user = User::factory()->withRole(RoleName::Attendee)->create();

        $this->roles($user, ['organizer'])->assertSessionHasNoErrors();
        $this->assertTrue($user->fresh()->hasRole(RoleName::Organizer));
        $this->assertTrue($user->fresh()->hasRole(RoleName::Attendee)); // everyone keeps it

        $this->roles($user, [])->assertSessionHasNoErrors();
        $this->assertFalse($user->fresh()->hasRole(RoleName::Organizer));
        $this->assertTrue($user->fresh()->hasRole(RoleName::Attendee));
    }

    public function test_an_admin_cannot_drop_their_own_admin_role(): void
    {
        User::factory()->withRole(RoleName::Admin)->create(); // not the last admin either

        $this->roles($this->admin, [])->assertSessionHasErrors('roles');
        $this->assertTrue($this->admin->fresh()->hasRole(RoleName::Admin));
    }

    public function test_the_last_admin_stays_an_admin(): void
    {
        $other = User::factory()->withRole(RoleName::Admin)->create();

        $this->roles($other, [])->assertSessionHasNoErrors(); // two admins -> one
        $this->assertFalse($other->fresh()->hasRole(RoleName::Admin));

        // Now $this->admin is the only one; another admin could not remove them either.
        $other->roles()->attach(\App\Models\Role::where('name', 'admin')->value('id'));
        $this->admin->roles()->detach(\App\Models\Role::where('name', 'admin')->value('id'));
        $this->actingAs($other)->put(route('admin.users.roles', $other), ['roles' => []])->assertSessionHasErrors('roles');
    }

    public function test_unknown_roles_are_rejected(): void
    {
        $user = User::factory()->create();

        $this->roles($user, ['superuser'])->assertSessionHasErrors('roles.0');
    }

    // --- report -------------------------------------------------------------

    public function test_report_counts_paid_sales_by_payment_day_in_turkish_time(): void
    {
        $event = Event::factory()->create(['title' => 'Gece Konseri', 'starts_at' => now()->addWeek()]);
        $type = TicketType::factory()->create(['event_id' => $event->id, 'price' => 10000, 'quantity' => 100]);

        $this->sale($type, 2, '2026-12-20 23:30'); // 20 Dec in Turkey (20:30 UTC)
        $this->sale($type, 1, '2026-12-21 00:30'); // 21 Dec in Turkey (20 Dec 21:30 UTC)
        $this->sale($type, 5, '2026-11-01 12:00'); // outside the range
        app(OrderService::class)->place(User::factory()->create(), $event, [$type->id => 3]); // unpaid: not a sale

        $response = $this->actingAs($this->admin)
            ->get(route('admin.reports.index', ['from' => '2026-12-20', 'to' => '2026-12-21']))
            ->assertOk();

        $this->assertSame(['revenue' => 30000, 'orders' => 2, 'tickets' => 3, 'average' => 15000], $response->viewData('summary'));
        $this->assertSame(['2026-12-20' => 20000, '2026-12-21' => 10000], $response->viewData('daily')->all());
        $this->assertSame('Gece Konseri', $response->viewData('events')->first()['title']);
    }

    public function test_report_range_is_validated(): void
    {
        $this->actingAs($this->admin)->get(route('admin.reports.index', ['from' => '2026-12-10', 'to' => '2026-12-01']))
            ->assertSessionHasErrors('to');
        $this->actingAs($this->admin)->get(route('admin.reports.index', ['from' => '2024-01-01', 'to' => '2026-12-01']))
            ->assertSessionHasErrors('to');
    }

    public function test_report_downloads_as_csv(): void
    {
        $event = Event::factory()->create(['title' => 'Şehir, Işık ve Ses', 'starts_at' => now()->addWeek()]);
        $type = TicketType::factory()->create(['event_id' => $event->id, 'price' => 12550, 'quantity' => 100]);
        $this->sale($type, 2, '2026-12-21 10:00');

        $response = $this->actingAs($this->admin)->get(route('admin.reports.export', ['from' => '2026-12-21', 'to' => '2026-12-21']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $csv = $response->streamedContent();
        $this->assertStringContainsString('"Şehir, Işık ve Ses"', $csv); // the comma is quoted
        $this->assertStringContainsString(',2,251.00', $csv);
    }
}
