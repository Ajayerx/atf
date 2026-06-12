<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Screen extends Model
{
    protected $fillable = ['design_id', 'name_1', 'price_1_per_sqm', 'name_2', 'price_2_per_sqm', 'is_active'];

    protected $casts = [
        'price_1_per_sqm' => 'decimal:2',
        'price_2_per_sqm' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function getNameAttribute($value): ?string
    {
        return $value ?? $this->attributes['name_2'] ?? $this->attributes['name_1'] ?? null;
    }

    public function getPricePerSqmAttribute($value): ?string
    {
        return $value ?? $this->attributes['price_2_per_sqm'] ?? $this->attributes['price_1_per_sqm'] ?? null;
    }

    public function design()
    {
        return $this->belongsTo(Design::class);
    }
}
