<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Viewstory extends Model
{
    use HasFactory;
    protected $table = 'view_story';

    protected $fillable = [ 'id', 'viewuser_id', 'story_id', 'uplodestoryuser_id'];

    public function story()
    {
        return $this->belongsTo(Story::class, 'story_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'viewuser_id');
    }

}



