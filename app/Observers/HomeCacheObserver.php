<?php

namespace App\Observers;

use Illuminate\Support\Facades\Cache;

class HomeCacheObserver
{
    /**
     * Handle the model "saved" event.
     */
    public function saved($model): void
    {
        Cache::forget('home_page_data');
    }

    /**
     * Handle the model "deleted" event.
     */
    public function deleted($model): void
    {
        Cache::forget('home_page_data');
    }
}
