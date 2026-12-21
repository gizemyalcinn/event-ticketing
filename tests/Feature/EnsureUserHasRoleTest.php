<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;
use ValueError;

class EnsureUserHasRoleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Test-only routes, so the middleware is tested on its own.
        Route::middleware('role:admin,organizer')->get('/_test/staff', fn () => 'ok');
        Route::middleware('role:admn')->get('/_test/typo', fn () => 'ok');
    }

    public function test_guest_gets_401(): void
    {
        $this->get('/_test/staff')->assertUnauthorized();
    }

    public function test_user_without_required_role_gets_403(): void
    {
        $attendee = User::factory()->withRole(RoleName::Attendee)->create();

        $this->actingAs($attendee)->get('/_test/staff')->assertForbidden();
    }

    public function test_user_without_any_role_gets_403(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/_test/staff')->assertForbidden();
    }

    public function test_admin_passes(): void
    {
        $admin = User::factory()->withRole(RoleName::Admin)->create();

        $this->actingAs($admin)->get('/_test/staff')->assertOk()->assertSee('ok');
    }

    public function test_organizer_passes_because_any_listed_role_is_enough(): void
    {
        $organizer = User::factory()->withRole(RoleName::Organizer)->create();

        $this->actingAs($organizer)->get('/_test/staff')->assertOk();
    }

    public function test_unknown_role_name_in_route_fails_loudly(): void
    {
        $admin = User::factory()->withRole(RoleName::Admin)->create();

        $this->withoutExceptionHandling();
        $this->expectException(ValueError::class);

        $this->actingAs($admin)->get('/_test/typo');
    }
}
