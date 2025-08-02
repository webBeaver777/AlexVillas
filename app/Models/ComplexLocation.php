<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @mixin IdeHelperComplexLocation
 */
class ComplexLocation extends Model
{
    use HasFactory;

    protected $guarded = false;

    protected $casts = [
        'features' => 'array',
    ];

    public function complex(): BelongsTo
    {
        return $this->belongsTo(Complex::class);
    }
}
