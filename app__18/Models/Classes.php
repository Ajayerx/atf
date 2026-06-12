<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;

class Classes extends Model
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'classes';

    protected $fillable = [ 'title','price','start_time','end_time','gym_id','trainer_id','category_id','date','max_seat','description' ];


    public function trainer() {
        return $this->belongsTo(User::class, 'trainer_id', 'id');
    }

    public function category() {
        return $this->belongsTo(ClassCategory::class, 'category_id', 'id');
    }

     public function gym() {
        return $this->belongsTo(Gym::class, 'gym_id', 'id');
    }

}
