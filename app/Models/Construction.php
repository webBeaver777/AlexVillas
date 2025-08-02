<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @mixin IdeHelperConstruction
 */
class Construction extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $guarded = false;

    protected $table = 'constructions';

    public function complex(): BelongsTo
    {
        return $this->belongsTo(Complex::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('constructions')
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->withResponsiveImages();
    }
}
