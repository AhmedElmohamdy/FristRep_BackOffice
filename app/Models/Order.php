<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'user_id',
        'order_number',
        'name',
        'phone',
        'email',
        'address',
        'city',
        'notes',
        'payment_method',
        'vodafone_number',
        'payment_status',
        'status',
        'subtotal',
        'shipping_fee',
        'discount',
        'total',
    ];

    protected $casts = [
        'subtotal'     => 'decimal:2',
        'shipping_fee' => 'decimal:2',
        'discount'     => 'decimal:2',
        'total'        => 'decimal:2',
    ];

    protected static function boot(): void
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->id)) {
                $model->id = Str::uuid()->toString();
            }
            if (empty($model->order_number)) {
                $model->order_number = static::generateOrderNumber();
            }
        });
    }

    public static function generateOrderNumber(): string
    {
        $latest = static::withTrashed()->latest()->first();
        $next   = $latest ? (intval(substr($latest->order_number, -5)) + 1) : 1;
        return 'ORD-' . date('Y') . '-' . str_pad($next, 5, '0', STR_PAD_LEFT);
    }

    // ─── Status Helpers ───────────────────────────────────────

    public function getStatusColorAttribute(): string
    {
        return match($this->status) {
            'pending'    => 'bg-yellow-100 text-yellow-700',
            'confirmed'  => 'bg-blue-100 text-blue-700',
            'processing' => 'bg-purple-100 text-purple-700',
            'shipped'    => 'bg-indigo-100 text-indigo-700',
            'delivered'  => 'bg-green-100 text-green-700',
            'cancelled'  => 'bg-red-100 text-red-700',
            default      => 'bg-gray-100 text-gray-700',
        };
    }

    public function getPaymentStatusColorAttribute(): string
    {
        return match($this->payment_status) {
            'pending'  => 'bg-yellow-100 text-yellow-700',
            'paid'     => 'bg-green-100 text-green-700',
            'failed'   => 'bg-red-100 text-red-700',
            'refunded' => 'bg-gray-100 text-gray-700',
            default    => 'bg-gray-100 text-gray-700',
        };
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match($this->payment_method) {
            'cash_on_delivery' => 'Cash on Delivery',
            'vodafone_cash'    => 'Vodafone Cash',
            default            => $this->payment_method,
        };
    }

    // ─── Relationships ────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
