<?php

namespace App\Http\Controllers\Auth;

use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoLoginController extends Controller
{
    /**
     * One-click sign-in as a demo user of the given role. Only exists when demo mode is on.
     */
    public function __invoke(Request $request, RoleName $role): RedirectResponse
    {
        abort_unless(config('app.demo_mode'), 404);

        $user = User::whereHas('roles', fn ($q) => $q->where('name', $role->value))
            // The attendee demo should be a plain attendee, not an organizer who also buys tickets.
            ->when($role === RoleName::Attendee, fn ($q) => $q->whereDoesntHave(
                'roles',
                fn ($q) => $q->whereIn('name', [RoleName::Admin->value, RoleName::Organizer->value])
            ))
            ->orderBy('id')
            ->firstOrFail();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('home'));
    }
}
