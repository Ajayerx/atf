<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Story extends Model
{
    use HasFactory;
    protected $table = 'story';

    protected $fillable = [ 'id', 'user_id', 'image_video', 'title', 'upload_time','ending_time'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function views()
    {
        return $this->hasMany(Viewstory::class, 'story_id');
    }
    public function messages()
    {
        return $this->hasMany(Message::class, 'story_id');
    }
}
