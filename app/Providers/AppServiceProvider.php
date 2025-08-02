<?php

namespace App\Providers;

use App\Models\BlockFiveSection;
use App\Models\BlockFourSection;
use App\Models\BlockSixthSection;
use App\Models\BlockThirdSection;
use App\Models\BlockTwoSection;
use App\Models\Complex;
use App\Models\MainHeadSection;
use App\Models\Post;
use App\Observers\HomeCacheObserver;
use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap application services.
     */
    public function boot(): void
    {
        $this->registerModelObservers();
    }

    /**
     * Register observers for models.
     */
    protected function registerModelObservers(): void
    {
        Collection::make([
            Post::class,
            Complex::class,
            MainHeadSection::class,
            BlockTwoSection::class,
            BlockThirdSection::class,
            BlockFourSection::class,
            BlockFiveSection::class,
            BlockSixthSection::class,
        ])->each(function (string $modelClass): void {
            $modelClass::observe(HomeCacheObserver::class);
        });
    }
}
