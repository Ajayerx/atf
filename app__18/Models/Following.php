<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Following extends Model
{
    use HasFactory;

    protected $table = 'followings';
    protected $guarded = array();

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'user_following_id' => 'integer',
        'status' => 'integer',
    ];

    public function following()
    {
        return $this->belongsTo(User::class, 'user_following_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
