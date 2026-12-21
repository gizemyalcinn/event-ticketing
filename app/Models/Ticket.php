<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    protected $fillable = ['order_item_id', 'code', 'checked_in_at'];

    protected function casts(): array
    {
        return [
            'checked_in_at' => 'datetime',
        ];
    }

    public function orderItem(): BelongsTo
    {
        return $this->belongsTo(OrderItem::class);
    }

    /** No 0/O, 1/I/L: the code may be read aloud or typed at the door. */
    private const CODE_ALPHABET = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';

    /** A new unique code like KCN-7QX4-M2PA. The unique index in the database is the final guard. */
    public static function generateCode(): string
    {
        do {
            $chars = '';
            for ($i = 0; $i < 8; $i++) {
                $chars .= self::CODE_ALPHABET[random_int(0, strlen(self::CODE_ALPHABET) - 1)];
            }
            $code = 'KCN-'.substr($chars, 0, 4).'-'.substr($chars, 4);
        } while (static::where('code', $code)->exists());

        return $code;
    }
}
