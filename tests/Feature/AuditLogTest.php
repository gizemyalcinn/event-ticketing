<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\AuditLog;
use App\Models\Event;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(RoleName $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::firstOrCreate(['name' => $role->value]));

        return $user;
    }

    public function test_sign_ins_are_recorded_without_what_was_typed(): void
    {
        $user = User::factory()->create(['email' => 'ayse@example.com', 'password' => 'mavi-bisiklet-42']);

        $this->post('/login', ['email' => 'ayse@example.com', 'password' => 'wrong-guess']);
        $this->post('/login', ['email' => 'nobody@example.com', 'password' => 'wrong-guess']);
        $this->post('/login', ['email' => 'ayse@example.com', 'password' => 'mavi-bisiklet-42']);
        $this->post('/logout');

        $this->assertSame(['login.failed', 'login.failed', 'login', 'logout'], AuditLog::orderBy('id')->pluck('action')->all());
        $this->assertSame([$user->id, null, $user->id, $user->id], AuditLog::orderBy('id')->pluck('subject_id')->all());

        $everything = AuditLog::all()->toJson();
        foreach (['wrong-guess', 'mavi-bisiklet', 'ayse@', 'nobody@'] as $typed) {
            $this->assertStringNotContainsString($typed, $everything);
        }
    }

    public function test_api_sign_ins_are_recorded(): void
    {
        $user = User::factory()->create(['email' => 'ayse@example.com', 'password' => 'mavi-bisiklet-42']);

        $this->postJson('/api/tokens', ['email' => 'ayse@example.com', 'password' => 'wrong', 'device_name' => 'x'])->assertUnprocessable();
        $this->postJson('/api/tokens', ['email' => 'ayse@example.com', 'password' => 'mavi-bisiklet-42', 'device_name' => 'x'])->assertSuccessful();

        $this->assertSame(['login.failed', 'token.created'], AuditLog::orderBy('id')->pluck('action')->all());
        $this->assertSame($user->id, AuditLog::latest('id')->first()->user_id);
    }

    public function test_role_changes_say_who_changed_what(): void
    {
        $admin = $this->userWithRole(RoleName::Admin);
        $user = $this->userWithRole(RoleName::Attendee);
        Role::firstOrCreate(['name' => 'organizer']);
        $roles = ['roles' => ['organizer']];

        $this->actingAs($admin)->put(route('admin.users.roles', $user), $roles);
        $this->actingAs($admin)->put(route('admin.users.roles', $user), $roles); // nothing changed

        $log = AuditLog::sole();
        $this->assertSame('user.roles_changed', $log->action);
        $this->assertSame([$admin->id, $user->id], [$log->user_id, $log->subject_id]);
        $this->assertSame(['from' => ['attendee'], 'to' => ['attendee', 'organizer']], $log->details);
    }

    public function test_event_changes_are_recorded_and_outlive_the_event(): void
    {
        $organizer = $this->userWithRole(RoleName::Organizer);
        $event = Event::factory()->draft()->for($organizer)->create(['starts_at' => now()->addMonth()]);
        $event->ticketTypes()->create(['name' => 'Normal', 'price' => 1000, 'quantity' => 5]);
        $this->actingAs($organizer);

        $this->post(route('organizer.events.publish', $event));
        $this->post(route('organizer.events.unpublish', $event));
        $this->delete(route('organizer.events.destroy', $event));

        $this->assertModelMissing($event);
        $this->assertSame(['event.published', 'event.unpublished', 'event.deleted'], AuditLog::where('subject_id', $event->id)->orderBy('id')->pluck('action')->all());
    }

    public function test_records_cannot_be_edited_and_old_ones_are_removed(): void
    {
        $old = AuditLog::record('login');
        $this->travel(AuditLog::KEEP_DAYS + 1)->days();
        $new = AuditLog::record('login');

        $this->artisan('audit:prune')->assertSuccessful();
        $this->assertModelMissing($old);
        $this->assertModelExists($new);
        $this->artisan('audit:show')->assertSuccessful();

        $this->expectException(LogicException::class);
        $new->update(['action' => 'nothing.happened']);
    }

    public function test_report_downloads_are_recorded_and_cells_cannot_be_formulas(): void
    {
        $admin = $this->userWithRole(RoleName::Admin);
        $event = Event::factory()->create(['title' => '=HYPERLINK("http://evil.example")']);
        $type = $event->ticketTypes()->create(['name' => 'Normal', 'price' => 1000, 'quantity' => 5]);
        $order = Order::create(['user_id' => $admin->id, 'status' => 'paid', 'total_amount' => 1000, 'paid_at' => now()]);
        $order->orderItems()->create(['ticket_type_id' => $type->id, 'quantity' => 1, 'unit_price' => 1000]);

        $csv = $this->actingAs($admin)->get(route('admin.reports.export'))->streamedContent();

        $this->assertStringContainsString("'=HYPERLINK", $csv);
        $this->assertSame('report.exported', AuditLog::sole()->action);
    }
}
