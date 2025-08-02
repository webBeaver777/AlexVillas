<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactFormRequest;
use App\Services\ContactFormService;
use Illuminate\Http\JsonResponse;

class ContactFormController extends Controller
{
    public function __construct(
        protected ContactFormService $service
    ) {}

    public function store(ContactFormRequest $request): JsonResponse
    {
        $this->service->processContactForm($request->validated());

        return response()->json(['message' => 'Your request has been sent successfully!']);
    }
}
