<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PtType extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'branch_id',
    ];

    public function gym()
    {
        return $this->belongsTo(Gym::class, 'branch_id', 'id');
    }
}
