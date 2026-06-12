<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageCategory extends Model
{
    use HasFactory;

    protected $fillable = ['id', 'gym_id', 'title', 'status'];

    protected $table = 'package_categories';

    public function branch()
    {
        return $this->belongsTo(Gym::class, 'gym_id', 'id');
    }
}
