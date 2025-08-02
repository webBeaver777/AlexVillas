<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @mixin IdeHelperBlockFourSection
 */
class BlockFourSection extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $guarded = false;

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('b4_image')
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->singleFile();
    }
}
