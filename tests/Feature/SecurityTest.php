<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\Event;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Protections that are easy to lose by accident: each one would fail silently in a browser. */
class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(RoleName $role, array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        $user->roles()->attach(Role::firstOrCreate(['name' => $role->value]));

        return $user;
    }

    private function register(string $password)
    {
        Role::firstOrCreate(['name' => 'attendee']);

        return $this->post('/register', [
            'name' => 'Ayşe Yılmaz', 'email' => 'ayse@example.com', 'account_type' => 'attendee',
            'password' => $password, 'password_confirmation' => $password, 'terms' => '1', 'adult' => '1',
        ]);
    }

    public function test_pages_send_security_headers_and_block_inline_scripts(): void
    {
        $response = $this->get('/')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeaderMissing('Strict-Transport-Security'); // plain http in tests

        $policy = $response->headers->get('Content-Security-Policy');
        $this->assertStringContainsString("default-src 'self'", $policy);
        $this->assertStringNotContainsString('unsafe-inline', $policy);

        $this->get('https://localhost/')->assertHeader('Strict-Transport-Security');
        $this->getJson('/api/events')->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_no_view_uses_inline_scripts_the_policy_would_block(): void
    {
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views'), \FilesystemIterator::SKIP_DOTS));

        foreach ($files as $file) {
            if (str_contains(str_replace('\\', '/', $file), '/views/vendor/')) {
                continue; // the API docs page has its own policy (SecurityHeaders)
            }
            $this->assertDoesNotMatchRegularExpression('/\son[a-z]+="|\sstyle="|<script(?![^>]*src)|<style/i', file_get_contents($file), $file);
        }
    }

    public function test_no_page_loads_anything_from_another_site(): void
    {
        config(['scramble.middleware' => ['web']]);

        foreach (['/', '/login', '/register', '/privacy', '/terms', '/docs/api'] as $page) {
            $html = $this->get($page)->assertOk()->getContent();
            preg_match_all('/<(?:script|img|iframe)[^>]*\ssrc="([^"]+)"|<link[^>]*rel="(?:stylesheet|preload|icon)"[^>]*href="([^"]+)"/', $html, $found);

            foreach (array_filter([...$found[1], ...$found[2]]) as $url) {
                $this->assertStringStartsWith(url('/'), $url, $page);
            }
        }
    }

    public function test_other_websites_cannot_read_the_api_from_a_browser(): void
    {
        $this->getJson('/api/events', ['Origin' => 'https://evil.example'])
            ->assertOk()
            ->assertHeaderMissing('Access-Control-Allow-Origin');
    }

    public function test_login_tries_are_limited_per_account_across_addresses_and_the_api(): void
    {
        User::factory()->create(['email' => 'ayse@example.com']);

        foreach (range(1, 5) as $i) {
            $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.'.$i])
                ->post('/login', ['email' => 'ayse@example.com', 'password' => 'wrong'])->assertRedirect();
        }

        $this->withServerVariables(['REMOTE_ADDR' => '10.0.0.99']);
        $this->post('/login', ['email' => 'Ayse@example.com', 'password' => 'wrong'])->assertTooManyRequests();
        $this->postJson('/api/tokens', ['email' => 'ayse@example.com', 'password' => 'wrong', 'device_name' => 'x'])->assertTooManyRequests();

        // Somebody else can still sign in.
        $this->post('/login', ['email' => 'mehmet@example.com', 'password' => 'wrong'])->assertRedirect();
    }

    public function test_weak_passwords_are_refused(): void
    {
        foreach (['short1', 'onlyletters', '12345678901', 'Password123'] as $weak) {
            $this->register($weak)->assertSessionHasErrors('password');
        }
        $this->assertGuest();

        $this->register('mavi-bisiklet-42')->assertSessionHasNoErrors();
        $this->assertAuthenticated();
    }

    public function test_api_tokens_expire_after_thirty_days(): void
    {
        $token = User::factory()->create()->createToken('phone')->plainTextToken;

        $this->withToken($token)->getJson('/api/tickets')->assertOk();

        $this->app['auth']->forgetGuards();
        $this->travel(31)->days();
        $this->withToken($token)->getJson('/api/tickets')->assertUnauthorized();
    }

    public function test_changing_the_id_in_the_address_does_not_open_someone_elses_order(): void
    {
        $order = Order::create(['user_id' => User::factory()->create()->id, 'status' => 'pending', 'total_amount' => 1000]);
        $this->actingAs(User::factory()->create());

        $this->get(route('orders.show', $order))->assertForbidden();
        $this->post(route('orders.pay', $order))->assertForbidden();
        $this->post(route('orders.cancel', $order))->assertForbidden();
    }

    public function test_extra_form_fields_are_not_saved(): void
    {
        $organizer = $this->userWithRole(RoleName::Organizer);
        $event = Event::factory()->draft()->for($organizer)->create();

        $this->actingAs($organizer)->put(route('organizer.events.update', $event), [
            'title' => 'Yeni ad', 'venue_id' => $event->venue_id, 'starts_at' => now()->addWeek()->format('Y-m-d\TH:i'),
            'user_id' => User::factory()->create()->id, 'status' => 'published',
        ])->assertSessionHasNoErrors();

        $event->refresh();
        $this->assertSame('Yeni ad', $event->title);
        $this->assertSame($organizer->id, $event->user_id);
        $this->assertSame('draft', $event->status->value);
    }

    public function test_event_text_is_escaped(): void
    {
        $event = Event::factory()->create(['description' => '<script>alert(1)</script>']);

        $this->get(route('events.show', $event))
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_the_open_demo_admin_cannot_read_real_people(): void
    {
        $admin = $this->userWithRole(RoleName::Admin, ['name' => 'Admin', 'email' => 'admin@example.com']);
        User::factory()->create(['name' => 'Şule Gerçek', 'email' => 'sule@gmail.test']);
        User::factory()->create(['name' => 'Demo Kişi', 'email' => 'demo@example.org']);
        $this->actingAs($admin);

        config(['app.demo_mode' => true]);
        $this->get(route('admin.users.index'))
            ->assertSee('Demo Kişi')->assertSee('demo@example.org')
            ->assertSee('Ş*** G***')->assertSee('s***@***')
            ->assertDontSee('Şule Gerçek')->assertDontSee('sule@gmail.test');
        // The search box must not confirm a guess either.
        $this->get(route('admin.users.index', ['q' => 'sule@gmail']))->assertDontSee('s***@***');

        // The sales report names organizers, on the page and in the CSV.
        $event = Event::factory()->for(User::where('email', 'sule@gmail.test')->first())->create();
        $type = $event->ticketTypes()->create(['name' => 'Normal', 'price' => 1000, 'quantity' => 5]);
        $order = Order::create(['user_id' => $admin->id, 'status' => 'paid', 'total_amount' => 1000, 'paid_at' => now()]);
        $order->orderItems()->create(['ticket_type_id' => $type->id, 'quantity' => 1, 'unit_price' => 1000]);
        $this->get(route('admin.reports.index'))->assertSee('Ş*** G***')->assertDontSee('Şule Gerçek');
        $this->assertStringNotContainsString('Şule Gerçek', $this->get(route('admin.reports.export'))->streamedContent());

        // A real installation's admin sees everyone.
        config(['app.demo_mode' => false]);
        $this->get(route('admin.users.index', ['q' => 'sule@gmail']))->assertSee('Şule Gerçek')->assertSee('sule@gmail.test');
    }
}
