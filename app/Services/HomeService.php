<?php

namespace App\Services;

use App\Models\BlockFiveSection;
use App\Models\BlockFourSection;
use App\Models\BlockSixthSection;
use App\Models\BlockThirdSection;
use App\Models\BlockTwoSection;
use App\Models\Complex;
use App\Models\MainHeadSection;
use App\Models\Post;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class HomeService
{
    protected string $cacheKey = 'home_page_data';

    protected int $cacheTtl = 86400; // 24 часа в секундах

    public function getHomePageData(): array
    {
        return Cache::remember($this->cacheKey, $this->cacheTtl, function () {
            return [
                'randomPosts' => $this->getRandomPosts(),
                'lastPost' => $this->getLastPost(),
                'allComplex' => $this->getAllComplex(),
                'lastComplex' => $this->getLastComplex(),
                'mainHeadSection' => $this->getMainHeadSection(),
                'blockTwoSection' => $this->getBlockTwoSection(),
                'blockThirdSection' => $this->getBlockThirdSection(),
                'blockFourSection' => $this->getBlockFourSection(),
                'blockFiveSection' => $this->getBlockFiveSection(),
                'blockSixthSection' => $this->getBlockSixthSection(),
            ];
        });
    }

    protected function getRandomPosts(): Collection
    {
        return Post::query()
            ->inRandomOrder()
            ->limit(3)
            ->get();
    }

    protected function getLastPost(): Post
    {
        return Post::query()
            ->latest()
            ->first();
    }

    protected function getLastComplex(): Complex
    {
        return Complex::query()
            ->latest()
            ->first();
    }

    protected function getAllComplex(): Collection
    {
        return Complex::all();
    }

    protected function getMainHeadSection(): MainHeadSection
    {
        return MainHeadSection::first();
    }

    protected function getBlockTwoSection(): BlockTwoSection
    {
        return BlockTwoSection::first();
    }

    protected function getBlockThirdSection(): BlockThirdSection
    {
        return BlockThirdSection::first();
    }

    protected function getBlockFourSection(): BlockFourSection
    {
        return BlockFourSection::first();
    }

    protected function getBlockFiveSection(): BlockFiveSection
    {
        return BlockFiveSection::first();
    }

    protected function getBlockSixthSection(): BlockSixthSection
    {
        return BlockSixthSection::first();
    }
}
