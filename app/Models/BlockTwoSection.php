<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @mixin IdeHelperBlockTwoSection
 */
class BlockTwoSection extends Model
{
    protected $guarded = false;

    protected $casts = [
        'advantages' => 'array',
    ];
}
