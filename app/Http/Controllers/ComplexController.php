<?php

namespace App\Http\Controllers;

use App\Services\ComplexService;
use Illuminate\View\View;

class ComplexController extends Controller
{
    public function __construct(
        protected ComplexService $service
    ) {}

    public function show(int $id): View
    {
        return view('pages.complex', $this->service->getComplexData($id));
    }
}
