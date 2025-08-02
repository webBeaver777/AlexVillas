<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CrmService
{
    public function createLead(array $requestData): void
    {
        $crm = config('crm.amocrm.api_url');

        $response = Http::post($crm, [
            'name' => $requestData['name'] ?? null,
            'phone' => $requestData['phone'] ?? null,
            'email' => $requestData['email'] ?? null,
            'comment' => $requestData['comment'] ?? null,
            'utm_medium' => $requestData['utm_medium'] ?? null,
            'teg' => $requestData['teg'] ?? null,
            'status_id' => $requestData['status_id'] ?? null,
        ]);

        if (! $response->successful()) {
            Log::error('CRM API Request Failed', [
                'url' => $crm,
                'request_data' => $requestData,
                'response_status' => $response->status(),
                'response_body' => $response->body(),
                'response_headers' => $response->headers(),
            ]);
        }
    }
}
