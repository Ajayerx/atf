<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    protected $fillable = ['material_id', 'name', 'hex', 'price_per_sqm', 'is_active'];

    protected $casts = [
        'price_per_sqm' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }
}
