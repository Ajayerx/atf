<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable=['gym_id','name', 'duration_unit', 'duration', 'price', 'packagetype_id', 'description', 'status' ];
    
    protected $casts = [
        'duration'      => 'integer',
        'price'         => 'double',
    ];

    

    public function packageType() {
        return $this->belongsTo(PackageCategory::class, 'packagetype_id', 'id');
    }

    public function branch() {
        return $this->belongsTo(Gym::class, 'gym_id', 'id');
    }
}
