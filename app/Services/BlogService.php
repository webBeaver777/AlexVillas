<?php

namespace App\Services;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BlogService
{
    public function getBlogData(): array
    {
        return [
            'posts' => $this->getPosts(),
            'categories' => $this->getCategories(),
        ];
    }

    public function getPostData(int $id): array
    {
        return [
            'post' => $this->getPost($id),
            'randomPosts' => $this->getRandomPosts($id),
        ];
    }

    protected function getPosts(): LengthAwarePaginator
    {
        return Post::query()
            ->orderBy('created_at', 'desc')
            ->paginate(10);
    }

    protected function getCategories(): Collection
    {
        return PostCategory::all();
    }

    protected function getPost(int $id)
    {
        return Post::findOrFail($id);
    }

    protected function getRandomPosts(int $excludeId): Collection
    {
        return Post::query()
            ->where('id', '!=', $excludeId)
            ->inRandomOrder()
            ->limit(3)
            ->get();
    }
}
