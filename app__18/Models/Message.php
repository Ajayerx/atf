<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;
    protected $table = 'message_chat';

    protected $fillable = [ 'id', 'send_user', 'receive_user', 'message', 'seen_status', 'story_id'];

    public function sender()
    {
        return $this->belongsTo(User::class, 'send_user');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'receive_user');
    }

    public function story()
    {
        return $this->belongsTo(Story::class, 'story_id');
    }
}
