<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

/**
 * @mixin IdeHelperComplex
 */
class Complex extends Model implements HasMedia
{
    use HasFactory;
    use InteractsWithMedia;

    protected $guarded = false;

    public function constructions(): HasMany
    {
        return $this->hasMany(Construction::class);
    }

    public function content(): HasMany
    {
        return $this->hasMany(ComplexContent::class);
    }

    public function location(): HasOne
    {
        return $this->hasOne(ComplexLocation::class);
    }

    public function registerMediaCollections(): void
    {
        // Коллекция для одного изображения меню
        $this
            ->addMediaCollection('complex_menu_image')
            ->useDisk('public')
            ->singleFile();

        // Коллекция для множества изображений меню
        $this
            ->addMediaCollection('complex_gallery')
            ->useDisk('public')
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this
            ->addMediaCollection('complex_background')
            ->useDisk('public')
            ->singleFile();
    }
}
