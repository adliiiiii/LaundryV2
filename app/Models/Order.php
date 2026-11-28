<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    public const STATUSES = ['diproses', 'selesai', 'diambil'];
    public const DELIVERY_STATUSES = ['menunggu', 'dijemput', 'diantar', 'diterima'];

    protected $fillable = ['customer_id', 'created_by', 'courier_id', 'order_code', 'customer_name', 'customer_phone', 'total_price', 'entry_date', 'estimated_finish_date', 'status', 'notes', 'pickup_method', 'delivery_status', 'delivery_fee', 'payment_method', 'payment_status', 'paid_amount'];
    protected $casts = ['total_price' => 'decimal:2', 'delivery_fee' => 'decimal:2', 'paid_amount' => 'decimal:2', 'entry_date' => 'date', 'estimated_finish_date' => 'date'];

    public function items(): HasMany { return $this->hasMany(OrderItem::class); }
    public function customer(): BelongsTo { return $this->belongsTo(Customer::class); }
    public function creator(): BelongsTo { return $this->belongsTo(User::class, 'created_by'); }
    public function courier(): BelongsTo { return $this->belongsTo(Courier::class); }
}
