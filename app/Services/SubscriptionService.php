<?php

namespace App\Services;

use App\Jobs\SendLeadToCrm;
use App\Models\Subscriber;
use Illuminate\Support\Facades\Log;

class SubscriptionService
{
    public function processSubscription(array $data): array
    {
        try {
            $this->createSubscriber($data);
            $this->dispatchToCrm($data);

            return [
                'status' => 'success',
                'message' => 'Thank you for subscribing!',
            ];

        } catch (\Exception $e) {
            Log::error('Subscription error: '.$e->getMessage());

            return [
                'status' => 'error',
                'message' => 'An error occurred while processing your subscription. Please try again later.',
            ];
        }
    }

    protected function createSubscriber(array $data): Subscriber
    {
        return Subscriber::create([
            'email' => $data['mail'],
            'ip_address' => $data['ip_address'],
        ]);
    }

    protected function dispatchToCrm(array $data): void
    {
        SendLeadToCrm::dispatch([
            'email' => $data['mail'],
            'utm_medium' => $data['utm_medium'] ?? null,
            'teg' => $data['teg'] ?? null,
            'status_id' => $data['status_id'] ?? null,
        ]);
    }
}
