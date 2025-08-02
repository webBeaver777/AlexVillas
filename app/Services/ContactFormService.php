<?php

namespace App\Services;

use App\Jobs\SendLeadToCrm;
use App\Models\ContactForm;

class ContactFormService
{
    public function processContactForm(array $data): void
    {
        $this->storeContact($data);
        $this->dispatchToCrm($data);
    }

    protected function storeContact(array $data): void
    {
        ContactForm::updateOrCreate(
            ['email' => $data['email']],
            [
                'name' => $data['name'],
                'phone' => $data['phone'],
                'message' => $data['message'] ?? null,
            ]
        );
    }

    protected function dispatchToCrm(array $data): void
    {
        SendLeadToCrm::dispatch([
            'name' => $data['name'],
            'lead_name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'comment' => $data['message'] ?? null,
            'utm_medium' => $data['utm_medium'] ?? null,
            'teg' => $data['teg'] ?? null,
            'status_id' => $data['status_id'] ?? null,
        ]);
    }
}
