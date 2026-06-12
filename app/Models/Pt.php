<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pt extends Model
{
    use HasFactory;

    protected $fillable = [
        'pt_name',
        'pt_start_date',
        'pt_end_date',
        'price',
        'gym_id',
        'pt_type',
        'description',
    ];

    protected $casts = [
        'pt_start_date' => 'date',
        'pt_end_date' => 'date',
        'price' => 'double',
    ];

    public function gym()
    {
        return $this->belongsTo(Gym::class, 'gym_id', 'id');
    }
}
