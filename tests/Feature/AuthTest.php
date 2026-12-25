<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (RoleName::cases() as $role) {
            Role::create(['name' => $role->value]);
        }
    }

    private function registration(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Ayşe Yılmaz',
            'email' => 'ayse@example.com',
            'password' => 'secret-pass-1',
            'password_confirmation' => 'secret-pass-1',
            'account_type' => 'attendee',
            'terms' => '1',
            'adult' => '1',
        ], $overrides);
    }

    public function test_login_and_register_pages_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('name="email"', false);
        $this->get('/register')->assertOk()->assertSee('name="account_type"', false);
    }

    public function test_attendee_can_register(): void
    {
        $this->post('/register', $this->registration())->assertRedirect(route('home'));

        $user = User::where('email', 'ayse@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue($user->hasRole(RoleName::Attendee));
        $this->assertFalse($user->hasRole(RoleName::Organizer));
    }

    public function test_registration_needs_the_terms_and_the_age_confirmed(): void
    {
        // A box that is already ticked is not a yes.
        $this->assertDoesNotMatchRegularExpression('/type="checkbox"[^>]*\schecked/', $this->get('/register')->getContent());

        $this->post('/register', $this->registration(['terms' => null]))->assertSessionHasErrors('terms');
        $this->post('/register', $this->registration(['adult' => null]))->assertSessionHasErrors('adult');
        $this->assertGuest();

        $this->post('/register', $this->registration())->assertSessionHasNoErrors();
        $this->assertNotNull(User::sole()->terms_accepted_at);
    }

    public function test_organizer_can_register(): void
    {
        $this->post('/register', $this->registration(['account_type' => 'organizer']));

        $this->assertTrue(User::where('email', 'ayse@example.com')->firstOrFail()->hasRole(RoleName::Organizer));
    }

    public function test_nobody_can_register_as_admin(): void
    {
        $this->post('/register', $this->registration(['account_type' => 'admin']))
            ->assertSessionHasErrors('account_type');

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'ayse@example.com']);
    }

    public function test_email_is_lowercased_and_must_be_unique(): void
    {
        $this->post('/register', $this->registration(['email' => 'Ayse@Example.com']));
        $this->assertDatabaseHas('users', ['email' => 'ayse@example.com']);

        auth()->logout();

        $this->post('/register', $this->registration(['email' => 'AYSE@example.com']))
            ->assertSessionHasErrors('email');
    }

    public function test_password_must_be_confirmed_and_long_enough(): void
    {
        $this->post('/register', $this->registration(['password_confirmation' => 'different']))
            ->assertSessionHasErrors('password');

        $this->post('/register', $this->registration(['password' => 'short', 'password_confirmation' => 'short']))
            ->assertSessionHasErrors('password');
    }

    public function test_user_can_log_in_and_out(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        $this->post('/login', ['email' => $user->email, 'password' => 'secret-pass'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected_with_a_message_on_email(): void
    {
        $user = User::factory()->create(['password' => 'secret-pass']);

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'wrong-pass'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_signed_in_user_is_sent_away_from_login_page(): void
    {
        $this->actingAs(User::factory()->create())->get('/login')->assertRedirect();
    }

    public function test_demo_login_is_hidden_when_demo_mode_is_off(): void
    {
        config(['app.demo_mode' => false]);

        $this->get('/login')->assertDontSee('/demo-login/', false);
        $this->post('/demo-login/admin')->assertNotFound();
        $this->assertGuest();
    }

    public function test_demo_login_signs_in_a_user_of_that_role(): void
    {
        config(['app.demo_mode' => true]);

        // An organizer who also buys tickets must not be picked as the attendee demo.
        User::factory()->withRole(RoleName::Organizer)->withRole(RoleName::Attendee)->create();
        $attendee = User::factory()->withRole(RoleName::Attendee)->create();

        $this->get('/login')->assertSee('/demo-login/attendee', false);
        $this->post('/demo-login/attendee')->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($attendee);
    }

    public function test_demo_login_rejects_unknown_role(): void
    {
        config(['app.demo_mode' => true]);

        $this->post('/demo-login/superuser')->assertNotFound();
    }

    public function test_language_switch_is_remembered_and_survives_logout(): void
    {
        $this->post('/locale', ['locale' => 'en'])->assertSessionHas('locale', 'en');
        $this->get('/login')->assertSee('Keep me signed in');

        $this->post('/locale', ['locale' => 'tr']);
        $this->get('/login')->assertSee('Oturumum açık kalsın');

        $this->post('/locale', ['locale' => 'de'])->assertSessionHasErrors('locale');

        $this->actingAs(User::factory()->create());
        $this->post('/locale', ['locale' => 'en']);
        $this->post('/logout');
        $this->assertSame('en', session('locale'));
    }
}
