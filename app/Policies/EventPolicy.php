<?php

namespace App\Policies;

use App\Enums\EventStatus;
use App\Enums\RoleName;
use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    /**
     * Admins can do everything. Returning null falls through to the ability method.
     */
    public function before(?User $user, string $ability): ?bool
    {
        if ($user?->hasRole(RoleName::Admin)) {
            return true;
        }

        return null;
    }

    /**
     * Everyone, guests included, can see the public event list.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Published events are public (guests too); drafts and cancelled ones only for the owner.
     */
    public function view(?User $user, Event $event): bool
    {
        if ($event->status === EventStatus::Published) {
            return true;
        }

        return $user?->id === $event->user_id;
    }

    /**
     * Only organizers can create events.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(RoleName::Organizer);
    }

    /**
     * Only the owner, and only while they are still an organizer.
     */
    public function update(User $user, Event $event): bool
    {
        return $this->isActiveOwner($user, $event);
    }

    /**
     * Only the owner, and only while they are still an organizer.
     */
    public function delete(User $user, Event $event): bool
    {
        return $this->isActiveOwner($user, $event);
    }

    /**
     * Scanning tickets at the door: the owner (admins pass through before()).
     */
    public function checkIn(User $user, Event $event): bool
    {
        return $this->isActiveOwner($user, $event);
    }

    private function isActiveOwner(User $user, Event $event): bool
    {
        return $user->id === $event->user_id
            && $user->hasRole(RoleName::Organizer);
    }
}
