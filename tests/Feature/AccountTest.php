<?php

namespace Tests\Feature;

use App\Enums\RoleName;
use App\Models\AuditLog;
use App\Models\Event;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    private function person(RoleName $role = RoleName::Attendee, string $email = 'ayse@gmail.test'): User
    {
        return User::factory()->withRole($role)->create(['name' => 'Ayşe Yılmaz', 'email' => $email]);
    }

    private function deleteAccount(User $user, string $password = 'password')
    {
        return $this->actingAs($user)->from('/account')->delete('/account', ['password' => $password]);
    }

    private function order(User $buyer, Event $event, string $status): Order
    {
        $type = $event->ticketTypes()->create(['name' => 'Normal', 'price' => 1000, 'quantity' => 5]);
        $order = Order::create(['user_id' => $buyer->id, 'status' => $status, 'total_amount' => 1000]);
        $order->orderItems()->create(['ticket_type_id' => $type->id, 'quantity' => 1, 'unit_price' => 1000]);

        return $order;
    }

    public function test_the_account_page_needs_a_sign_in_and_shows_your_details(): void
    {
        $this->get('/account')->assertRedirect('/login');
        $this->actingAs($this->person())->get('/account')->assertOk()->assertSee('ayse@gmail.test')->assertSee('data-confirm', false);
    }

    public function test_someone_without_history_is_deleted_completely(): void
    {
        $user = $this->person();
        $user->createToken('phone');

        $this->deleteAccount($user)->assertRedirect(route('home'))->assertSessionHas('status');

        $this->assertGuest();
        $this->assertModelMissing($user);
        $this->assertDatabaseEmpty('personal_access_tokens');
        $this->assertSame('account.deleted', AuditLog::latest('id')->first()->action);
    }

    public function test_a_buyer_becomes_anonymous_and_the_sale_stays(): void
    {
        $user = $this->person();
        $paid = $this->order($user, Event::factory()->create(), 'paid');
        $pending = $this->order($user, Event::factory()->create(), 'pending');

        $this->deleteAccount($user)->assertRedirect(route('home'));

        $user->refresh();
        $this->assertTrue($user->isDeleted());
        $this->assertStringNotContainsString('Ayşe', $user->toJson());
        $this->assertStringNotContainsString('ayse', $user->toJson());
        $this->assertSame('paid', $paid->fresh()->status->value);
        $this->assertSame('cancelled', $pending->fresh()->status->value);

        $this->post('/login', ['email' => 'ayse@gmail.test', 'password' => 'password']);
        $this->assertGuest();

        // Gone from the admin's list, and the address is free to sign up with again.
        $this->actingAs($this->person(RoleName::Admin, 'admin@gmail.test'))->get('/admin/users')->assertDontSee('account.invalid');
        $this->assertDatabaseMissing('users', ['email' => 'ayse@gmail.test']);
    }

    public function test_a_wrong_password_deletes_nothing_and_guesses_are_limited(): void
    {
        $user = $this->person();

        foreach (range(1, 5) as $i) {
            $this->deleteAccount($user, 'wrong')->assertSessionHasErrors('password');
        }
        $this->deleteAccount($user)->assertTooManyRequests();
        $this->assertModelExists($user);
    }

    public function test_an_organizer_with_events_on_sale_must_cancel_them_first(): void
    {
        $user = $this->person(RoleName::Organizer);
        $event = Event::factory()->for($user)->create(['starts_at' => now()->addMonth()]);
        $draft = Event::factory()->draft()->for($user)->create();

        $this->deleteAccount($user)->assertSessionHasErrors('account');
        $this->assertModelExists($draft);

        $event->update(['status' => 'cancelled']);
        $this->deleteAccount($user)->assertSessionHasNoErrors();
        $this->assertModelMissing($draft);
        $this->assertSame('Silinmiş hesap', $event->fresh()->user->shownName());
    }

    public function test_the_last_admin_cannot_leave(): void
    {
        $this->deleteAccount($this->person(RoleName::Admin))->assertSessionHasErrors('account');
    }

    public function test_shared_demo_accounts_cannot_be_deleted(): void
    {
        config(['app.demo_mode' => true]);
        $user = $this->person(email: 'demo@example.com');

        $this->actingAs($user)->get('/account')->assertOk()->assertDontSee('name="password"', false);
        $this->deleteAccount($user)->assertSessionHasErrors('account');
        $this->assertModelExists($user);
    }

    public function test_irreversible_buttons_ask_first(): void
    {
        $user = $this->person();
        $order = $this->order($user, Event::factory()->create(), 'pending');
        $this->actingAs($user)->get(route('orders.show', $order))->assertSee('data-confirm', false);

        $organizer = $this->person(RoleName::Organizer, 'org@gmail.test');
        $event = Event::factory()->draft()->for($organizer)->create();
        $event->ticketTypes()->create(['name' => 'Erken', 'price' => 1000, 'quantity' => 5]);
        $this->actingAs($organizer)->get(route('organizer.events.edit', $event))->assertSee('Erken bilet türü silinsin mi?');
    }

    public function test_every_turkish_text_has_a_translation(): void
    {
        $known = json_decode(file_get_contents(lang_path('tr.json')), true);
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(resource_path('views'), \FilesystemIterator::SKIP_DOTS));
        $missing = [];

        foreach ([...iterator_to_array($files), ...glob(app_path('Services/*.php')), ...glob(app_path('Http/Controllers/*.php'))] as $file) {
            preg_match_all("/__\('((?:[^'\\\\]|\\\\.)+)'/", file_get_contents($file), $found);
            foreach ($found[1] as $key) {
                $key = stripslashes($key);
                if (! isset($known[$key]) && ! preg_match('/^[a-z_]+\.[a-z_.]*$/', $key)) {
                    $missing[] = $key;
                }
            }
        }

        $this->assertSame([], array_values(array_unique($missing)));
    }
}
