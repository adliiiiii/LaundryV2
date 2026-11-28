<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActivityLog extends Model
{
    use HasFactory;

    public const ORDER_CREATED = 'order_created';

    public const STATUS_UPDATED = 'status_updated';

    protected $fillable = [
        'user_id',
        'user_name',
        'order_id',
        'order_code',
        'action',
        'from_status',
        'status',
        'description',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public static function record(string $action, string $description, ?Order $order = null, ?string $fromStatus = null): self
    {
        $user = auth()->user();

        return static::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'Sistem',
            'order_id' => $order?->id,
            'order_code' => $order?->order_code,
            'action' => $action,
            'from_status' => $fromStatus,
            'status' => $order?->status,
            'description' => $description,
        ]);
    }
}
