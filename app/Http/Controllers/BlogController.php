<?php

namespace App\Http\Controllers;

use App\Services\BlogService;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function __construct(
        protected BlogService $service
    ) {}

    public function index(): View
    {
        return view('pages.blog', $this->service->getBlogData());
    }

    public function show(int $id): View
    {
        return view('pages.post', $this->service->getPostData($id));
    }
}
