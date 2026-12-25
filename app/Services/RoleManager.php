<?php

namespace App\Services;

use App\Enums\RoleName;
use App\Models\AuditLog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Gives and takes organizer and admin roles. Every account keeps the attendee role, and the
 * site can never be left without an admin (nor can an admin lock themself out).
 */
class RoleManager
{
    /** Roles an admin may switch on and off from the panel. */
    public const MANAGED = [RoleName::Organizer, RoleName::Admin];

    /** @param  list<RoleName>  $wanted  the managed roles the user should have after this */
    public function sync(User $actor, User $user, array $wanted): void
    {
        $removesAdmin = $user->hasRole(RoleName::Admin) && ! in_array(RoleName::Admin, $wanted, true);

        if ($removesAdmin && $actor->is($user)) {
            throw ValidationException::withMessages(['roles' => __('You cannot remove your own admin role.')]);
        }

        DB::transaction(function () use ($actor, $user, $wanted, $removesAdmin) {
            if ($removesAdmin) {
                // Lock the admin rows so two admins cannot demote each other at the same moment.
                $admins = User::whereHas('roles', fn ($q) => $q->where('name', RoleName::Admin->value))
                    ->lockForUpdate()->pluck('id');

                if ($admins->count() <= 1) {
                    throw ValidationException::withMessages(['roles' => __('The site needs at least one admin.')]);
                }
            }

            $keep = $user->roles()->whereNotIn('name', array_map(fn ($r) => $r->value, self::MANAGED))->pluck('roles.id');
            $add = collect([...$wanted, RoleName::Attendee])
                ->map(fn (RoleName $role) => Role::firstOrCreate(['name' => $role->value])->id);

            $before = $user->roles()->orderBy('name')->pluck('name')->all();
            $user->roles()->sync($keep->merge($add)->unique()->values()->all());
            $after = $user->roles()->orderBy('name')->pluck('name')->all();

            if ($before !== $after) {
                AuditLog::record('user.roles_changed', $user, ['from' => $before, 'to' => $after], $actor->id);
            }
        });
    }
}
