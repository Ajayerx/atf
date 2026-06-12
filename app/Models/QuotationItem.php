<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuotationItem extends Model
{
    protected $fillable = [
        'quotation_id', 'position',
        'design_id', 'material_id', 'color_id', 'glass_id', 'screen_id', 'key_lock_id',
        'width_m', 'height_m', 'quantity',
        'area_sqm',
        'design_price', 'material_price', 'color_price', 'glass_price',
        'screen_price', 'key_lock_price', 'installation_rate_per_sqm',
        'unit_price', 'line_total',
    ];

    protected $casts = [
        'width_m' => 'decimal:3',
        'height_m' => 'decimal:3',
        'area_sqm' => 'decimal:4',
        'design_price' => 'decimal:2',
        'material_price' => 'decimal:2',
        'color_price' => 'decimal:2',
        'glass_price' => 'decimal:2',
        'screen_price' => 'decimal:2',
        'key_lock_price' => 'decimal:2',
        'installation_rate_per_sqm' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'line_total' => 'decimal:2',
    ];

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    public function design(): BelongsTo
    {
        return $this->belongsTo(Design::class);
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function color(): BelongsTo
    {
        return $this->belongsTo(Color::class);
    }

    public function glass(): BelongsTo
    {
        return $this->belongsTo(Glass::class);
    }

    public function screen(): BelongsTo
    {
        return $this->belongsTo(Screen::class);
    }

    public function keyLock(): BelongsTo
    {
        return $this->belongsTo(KeyLock::class);
    }
}
