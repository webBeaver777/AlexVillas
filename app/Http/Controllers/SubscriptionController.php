<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubscriptionRequest;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;

class SubscriptionController extends Controller
{
    public function __construct(
        protected SubscriptionService $service
    ) {}

    public function subscribe(SubscriptionRequest $request): JsonResponse
    {
        $response = $this->service->processSubscription($request->validated());

        return response()->json($response, $response['status'] === 'error' ? 500 : 200);
    }
}
