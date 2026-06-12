<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    protected $fillable = [
        'number', 'quotation_date', 'expiry_date',
        'customer_id', 'salesperson_id', 'salesperson_name', 'remarks',
        'discount_percent', 'installation_enabled', 'delivery_km',
        'products_subtotal', 'discount_amount', 'subtotal_after_discount',
        'installation_total', 'delivery_total', 'vat_amount', 'grand_total',
        'status', 'is_locked',
    ];

    protected $casts = [
        'quotation_date' => 'date',
        'expiry_date' => 'date',
        'discount_percent' => 'decimal:2',
        'installation_enabled' => 'boolean',
        'is_locked' => 'boolean',
        'delivery_km' => 'decimal:2',
        'products_subtotal' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'subtotal_after_discount' => 'decimal:2',
        'installation_total' => 'decimal:2',
        'delivery_total' => 'decimal:2',
        'vat_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function salesperson(): BelongsTo
    {
        return $this->belongsTo(User::class, 'salesperson_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class)->orderBy('position');
    }

    public function editRequests(): HasMany
    {
        return $this->hasMany(QuotationEditRequest::class);
    }

    public function isExpired(): bool
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    public static function nextNumber(): string
    {
        $prefix = 'QT-' . now()->format('Ym') . '-';
        $lastId = static::where('number', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('number');
        $seq = 1;
        if ($lastId) {
            $seq = (int) substr($lastId, strlen($prefix)) + 1;
        }

        return $prefix . str_pad((string) $seq, 4, '0', STR_PAD_LEFT);
    }
}
