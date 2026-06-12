<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = ['name', 'price_per_sqm', 'installation_rate_per_sqm', 'is_active'];

    protected $casts = [
        'price_per_sqm' => 'decimal:2',
        'installation_rate_per_sqm' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }
}
