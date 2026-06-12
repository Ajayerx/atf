<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KeyLock extends Model
{
    protected $fillable = ['design_id', 'name', 'price_each', 'is_active'];

    protected $casts = [
        'price_each' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function design()
    {
        return $this->belongsTo(Design::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }
}
