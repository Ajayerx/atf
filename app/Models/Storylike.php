<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Storylike extends Model
{
    use HasFactory;
    protected $table = 'story_like';

    protected $fillable = [ 'id', 'likeuser_id', 'story_id', 'uplodestoryuser_id'];

    public function story()
    {
        return $this->belongsTo(Story::class, 'story_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'likeuser_id');
    }

}



