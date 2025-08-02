<?php

namespace App\Http\Controllers;

use App\Services\AboutService;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __construct(
        protected AboutService $service
    ) {}

    public function index(): View
    {
        $data = $this->service->getAboutData();

        return view('pages.about', $data);
    }
}
