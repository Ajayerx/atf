<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Post extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'posts';
    protected $guarded = [];

    protected $casts = [
        'id' => 'integer',
        'company_id' => 'integer',
        'contest_id' => 'integer',
        'category_id' => 'integer',
        'user_id' => 'integer',
        'sound_id' => 'integer',
        'hashtag_id' => 'string',
        'title' => 'string',
        'type' => 'integer',
        'video' => 'string',
        'image' => 'string',
        'descripation' => 'string',
        'is_ads' => 'integer',
        'is_comment' => 'integer',
        'view' => 'integer',
        'status' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    public function contest()
    {
        return $this->belongsTo(Contest::class, 'contest_id');
    }
    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
    public function sound()
    {
        return $this->belongsTo(Sound::class, 'sound_id');
    }

    public static function Delete_All_Data($id)
    {
        Comment::where('post_id', $id)->delete();
        Like::where('post_id', $id)->delete();
        Notification::where('post_id', $id)->delete();
        Post_Report::where('post_id', $id)->delete();
    }
}
