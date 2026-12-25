<?php

namespace App\Services;

use App\Enums\EventStatus;
use App\Enums\OrderStatus;
use App\Enums\RoleName;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Deletes a person's account at their own request. Someone who never bought or organized
 * anything disappears completely. Otherwise sales history has to keep adding up, so the row
 * stays but no longer says who it was: no name, no email, no way to sign in.
 */
class AccountCloser
{
    public function __construct(private EventLifecycle $events) {}

    public function close(User $user): void
    {
        DB::transaction(function () use ($user) {
            $user = User::query()->whereKey($user->id)->lockForUpdate()->firstOrFail();

            // Everybody signs in to the shared demo accounts; one visitor must not remove them.
            if (config('app.demo_mode') && $user->isDemo()) {
                $this->fail(__('This is a shared demo account, so it cannot be deleted.'));
            }

            if ($user->hasRole(RoleName::Admin)
                && User::whereHas('roles', fn ($q) => $q->where('name', RoleName::Admin->value))->lockForUpdate()->pluck('id')->count() <= 1) {
                $this->fail(__('The site needs at least one admin.'));
            }

            // Buyers of an event still ahead need somebody at the door.
            if ($user->events()->where('status', EventStatus::Published)->where('starts_at', '>', now())->exists()) {
                $this->fail(__('You have upcoming events on sale. Cancel them first, then delete your account.'));
            }

            $user->events()->where('status', EventStatus::Draft)->whereDoesntHave('ticketTypes.orderItems')->get()
                ->each(fn ($draft) => $this->events->delete($draft));
            $user->orders()->where('status', OrderStatus::Pending)->update(['status' => OrderStatus::Cancelled]);

            AuditLog::record('account.deleted', $user, userId: $user->id);

            // Signed out everywhere: other browsers and API clients too.
            $user->tokens()->delete();
            $user->roles()->detach();
            if (config('session.driver') === 'database') {
                DB::table(config('session.table'))->where('user_id', $user->id)->delete();
            }

            if (! $user->orders()->exists() && ! $user->events()->exists()) {
                $user->delete();

                return;
            }

            $user->forceFill([
                'name' => 'Deleted account',
                'email' => Str::uuid().'@'.User::DELETED_DOMAIN,
                'email_verified_at' => null,
                'password' => Str::random(64),
                'remember_token' => null,
            ])->save();
        });
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['account' => $message]);
    }
}
