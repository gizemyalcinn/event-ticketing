<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\RoleName;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'terms_accepted_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class);
    }

    /** Reserved domains nobody can own an address at; the seeded demo people use them. */
    public const DEMO_DOMAINS = ['example.com', 'example.net', 'example.org', 'example.test'];

    /** Accounts deleted by their owner (see AccountCloser). ".invalid" can never be a real address. */
    public const DELETED_DOMAIN = 'account.invalid';

    public function isDemo(): bool
    {
        return in_array($this->emailDomain(), self::DEMO_DOMAINS, true);
    }

    public function isDeleted(): bool
    {
        return $this->emailDomain() === self::DELETED_DOMAIN;
    }

    private function emailDomain(): string
    {
        return mb_strtolower(Str::afterLast($this->email, '@'));
    }

    /**
     * Demo mode opens the admin panel to every visitor with one click, so a real person who
     * signed up must not be readable there. Seeded people use the reserved example domains.
     */
    public function isMasked(): bool
    {
        return config('app.demo_mode')
            && ! $this->isDemo()
            && ! $this->is(auth()->user());
    }

    /** The name for lists that other people see: "A*** Y***" for a masked person. */
    public function shownName(): string
    {
        if ($this->isDeleted()) {
            return __('Deleted account');
        }

        return $this->isMasked() ? preg_replace('/(\S)\S*/u', '$1***', $this->name) : $this->name;
    }

    public function shownEmail(): string
    {
        return $this->isMasked() ? mb_substr($this->email, 0, 1).'***@***' : $this->email;
    }

    /** Uses the loaded roles when they are there (lists), otherwise asks the database. */
    public function hasRole(RoleName $role): bool
    {
        if ($this->relationLoaded('roles')) {
            return $this->roles->contains('name', $role->value);
        }

        return $this->roles()->where('name', $role->value)->exists();
    }
}
