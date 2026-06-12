<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\InteractsWithMedia;

class Event extends Model
{
    use HasFactory, InteractsWithMedia;

    protected $table = 'events';

    protected $fillable = [ 'title','price','start_time','end_time','gym_id','trainer_id','category_id','date','max_seat','description','location'  ];


    public function trainer() {
        return $this->belongsTo(User::class, 'trainer_id', 'id');
    }

}
