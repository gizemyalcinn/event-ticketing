<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;
use LogicException;

/**
 * Who did what, and when: sign-ins and the actions that change access, stop sales or take data
 * out. Append-only; rows leave only by age (`audit:prune`). Never put passwords, tokens or
 * email addresses in the details.
 */
class AuditLog extends Model
{
    public const KEEP_DAYS = 90;

    public const UPDATED_AT = null;

    protected $fillable = ['user_id', 'action', 'subject_type', 'subject_id', 'details'];

    protected function casts(): array
    {
        return ['details' => 'array'];
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Audit records cannot be changed.'));
        static::deleting(fn () => throw new LogicException('Audit records cannot be deleted one by one.'));
    }

    /** @param  array<string, mixed>  $details */
    public static function record(string $action, ?Model $subject = null, array $details = [], ?int $userId = null): self
    {
        return self::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'subject_type' => $subject ? Str::snake(class_basename($subject)) : null,
            'subject_id' => $subject?->getKey(),
            'details' => $details ?: null,
        ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
