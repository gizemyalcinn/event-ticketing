<?php

namespace App\Http\Controllers\Admin;

use App\Enums\OrderStatus;
use App\Enums\RoleName;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\RoleManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Admin: find people and switch their organizer / admin roles. */
class UserController extends Controller
{
    public function __construct(private RoleManager $roles) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'role' => ['nullable', Rule::enum(RoleName::class)],
        ]);

        $users = User::query()
            ->whereNotLike('email', '%@'.User::DELETED_DOMAIN)
            ->with('roles')
            ->withCount(['events', 'orders' => fn ($q) => $q->where('status', OrderStatus::Paid)])
            ->when($filters['q'] ?? null, function ($query, $q) {
                // Case-insensitive on Postgres and SQLite alike.
                $term = '%'.mb_strtolower($q).'%';
                $query->where(fn ($w) => $w->whereRaw('LOWER(name) LIKE ?', [$term])->orWhereRaw('LOWER(email) LIKE ?', [$term]));

                // Searching must not give away what the list masks (see User::isMasked).
                if (config('app.demo_mode')) {
                    $query->where(function ($w) {
                        foreach (User::DEMO_DOMAINS as $domain) {
                            $w->orWhereLike('email', '%@'.$domain);
                        }
                    });
                }
            })
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->whereHas('roles', fn ($r) => $r->where('name', $role)))
            ->orderBy('name')
            ->paginate(25)
            ->withQueryString();

        return view('admin.users.index', ['users' => $users, 'filters' => $filters]);
    }

    public function updateRoles(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'roles' => ['array'],
            'roles.*' => [Rule::in(array_map(fn ($r) => $r->value, RoleManager::MANAGED))],
        ]);

        $this->roles->sync($request->user(), $user, array_map(fn ($r) => RoleName::from($r), $data['roles'] ?? []));

        return back()->with('status', __('Roles of :name saved.', ['name' => $user->shownName()]));
    }
}
