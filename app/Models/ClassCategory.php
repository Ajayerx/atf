<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class ClassCategory extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;


    protected $table = 'class_categories';
    protected $fillable = [ 'title' ];

    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'model');
    }
}
