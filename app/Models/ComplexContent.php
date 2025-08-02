<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @mixin IdeHelperComplexContent
 */
class ComplexContent extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $guarded = false;

    public function complex(): BelongsTo
    {
        return $this->belongsTo(Complex::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('content_images')
            ->useDisk('public')
            ->singleFile();
    }
}
