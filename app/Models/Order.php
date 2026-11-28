<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_ORDERED = 'Ordered';
    public const STATUS_IN_PROCESS = 'In process';
    public const STATUS_IN_ROUTE = 'In route';
    public const STATUS_DELIVERED = 'Delivered';

    public const STATUSES = [
        self::STATUS_ORDERED,
        self::STATUS_IN_PROCESS,
        self::STATUS_IN_ROUTE,
        self::STATUS_DELIVERED,
    ];

    protected $fillable = [
        'user_id',
        'invoice_number',
        'customer_name',
        'customer_number',
        'fiscal_info',
        'ordered_at',
        'delivery_address',
        'notes',
        'total',
        'status',
        'description',
    ];

    protected $casts = [
        'ordered_at' => 'datetime',
        'total' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public static function generateNextInvoiceNumber(): string
    {
        $lastOrder = static::withTrashed()
            ->whereNotNull('invoice_number')
            ->orderByDesc('id')
            ->first();

        $nextNumber = 1;

        if ($lastOrder && preg_match('/(\d+)$/', $lastOrder->invoice_number, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return 'INV-' . str_pad((string) $nextNumber, 5, '0', STR_PAD_LEFT);
    }
}