<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sharestory extends Model
{
    use HasFactory;
    protected $table = 'share_story';

    protected $fillable = [ 'id', 'shareuser_id', 'story_id', 'uplodestoryuser_id'];

    public function story()
    {
        return $this->belongsTo(Story::class, 'story_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'shareuser_id');
    }
}


