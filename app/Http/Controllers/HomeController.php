<?php

namespace App\Http\Controllers;

use App\Services\HomeService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected HomeService $service
    ) {}

    public function index(): View
    {
        return view('pages.index', $this->service->getHomePageData());
    }
}
