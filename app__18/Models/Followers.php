<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Followers extends Model
{
    use HasFactory;

    protected $table = 'followers';
    protected $guarded = array();

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'user_follow_id' => 'integer',
        'status' => 'integer',
    ];

    public function follow()
    {
        return $this->belongsTo(User::class, 'user_follow_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
