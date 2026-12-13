<?php

namespace App\Models;

use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletingScope;

#[Fillable([
    'user_id',
    'course_id',
    'order_number',
    'amount',
    'currency',
    'status',
    'midtrans_order_id',
    'payment_url',
    'paid_at',
])]
class Order extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_FAILED = 'failed';

    public const STATUS_PAID = 'paid';

    /** @use HasFactory<OrderFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        $relation = $this->belongsTo(User::class);
        $relation->getQuery()->withoutGlobalScope(SoftDeletingScope::class);

        return $relation;
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }
}
