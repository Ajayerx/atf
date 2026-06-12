<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'code', 'name', 'contact_name', 'phone', 'email',
        'address', 'location_link', 'company_name_details',
        'tax_id', 'distance_km', 'notes', 'created_by',
    ];

    protected $casts = [
        'distance_km' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $c) {
            if (! $c->code) {
                $last = static::orderByDesc('id')->value('id') ?? 0;
                $c->code = 'C-' . str_pad((string) ($last + 1), 5, '0', STR_PAD_LEFT);
            }
        });
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }

    public function changeRequests(): HasMany
    {
        return $this->hasMany(CustomerChangeRequest::class);
    }
}
