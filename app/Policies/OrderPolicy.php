<?php

namespace App\Policies;

use App\Enums\RoleName;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /** The buyer sees their order; admins can look at any order (support, reports). */
    public function view(User $user, Order $order): bool
    {
        return $user->id === $order->user_id || $user->hasRole(RoleName::Admin);
    }

    /** Only the buyer pays or cancels; not even an admin acts on someone else's order. */
    public function pay(User $user, Order $order): bool
    {
        return $user->id === $order->user_id;
    }

    public function cancel(User $user, Order $order): bool
    {
        return $user->id === $order->user_id;
    }
}
