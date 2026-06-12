<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class MobileAppHomeBannerModel extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    public $timestamps = ["created_at"];
    const UPDATED_AT = null;

    // Define a relationship to media
    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'model');
    }
}
