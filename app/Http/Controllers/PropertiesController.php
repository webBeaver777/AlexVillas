<?php

namespace App\Http\Controllers;

use App\Http\Requests\PropertyRequest;
use App\Services\PropertyService;
use Illuminate\View\View;

class PropertiesController extends Controller
{
    public function __construct(
        protected PropertyService $service
    ) {}

    public function index(PropertyRequest $request): View
    {
        $complexId = $request->input('complex_id');

        return view('pages.properties',
            $this->service->getPropertyData($complexId)
        );
    }
}
