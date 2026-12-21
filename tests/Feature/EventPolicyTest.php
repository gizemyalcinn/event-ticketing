<?php

namespace Tests\Feature;

use App\Enums\EventStatus;
use App\Enums\RoleName;
use App\Models\Event;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class EventPolicyTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    private Event $draft;

    private Event $published;

    protected function setUp(): void
    {
        parent::setUp();

        $this->owner = User::factory()->withRole(RoleName::Organizer)->create();
        $this->draft = Event::factory()->for($this->owner)->create(['status' => EventStatus::Draft]);
        $this->published = Event::factory()->for($this->owner)->create(['status' => EventStatus::Published]);
    }

    public function test_admin_can_do_everything_via_before(): void
    {
        $admin = User::factory()->withRole(RoleName::Admin)->create();

        $this->assertTrue($admin->can('create', Event::class));
        $this->assertTrue($admin->can('view', $this->draft));
        $this->assertTrue($admin->can('update', $this->draft));
        $this->assertTrue($admin->can('delete', $this->draft));
    }

    public function test_owner_can_manage_own_event(): void
    {
        $this->assertTrue($this->owner->can('view', $this->draft));
        $this->assertTrue($this->owner->can('update', $this->draft));
        $this->assertTrue($this->owner->can('delete', $this->draft));
    }

    public function test_other_organizer_cannot_touch_someone_elses_event(): void
    {
        $other = User::factory()->withRole(RoleName::Organizer)->create();

        $this->assertFalse($other->can('view', $this->draft));
        $this->assertFalse($other->can('update', $this->published));
        $this->assertFalse($other->can('delete', $this->published));
    }

    public function test_only_organizers_and_admins_can_create(): void
    {
        $attendee = User::factory()->withRole(RoleName::Attendee)->create();

        $this->assertTrue($this->owner->can('create', Event::class));
        $this->assertFalse($attendee->can('create', Event::class));
    }

    public function test_any_logged_in_user_can_view_the_list(): void
    {
        $attendee = User::factory()->withRole(RoleName::Attendee)->create();

        $this->assertTrue($attendee->can('viewAny', Event::class));
    }

    public function test_guest_sees_the_list_and_published_but_not_draft(): void
    {
        $this->assertTrue(Gate::forUser(null)->allows('viewAny', Event::class));
        $this->assertTrue(Gate::forUser(null)->allows('view', $this->published));
        $this->assertFalse(Gate::forUser(null)->allows('view', $this->draft));
    }

    public function test_owner_loses_edit_rights_when_organizer_role_is_removed(): void
    {
        $this->owner->roles()->detach(Role::where('name', RoleName::Organizer->value)->first());

        $this->assertFalse($this->owner->can('update', $this->draft));
        $this->assertFalse($this->owner->can('delete', $this->draft));
    }
}
