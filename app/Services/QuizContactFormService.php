<?php

namespace App\Services;

use App\Jobs\SendLeadToCrm;
use App\Models\QuizContactForm;

class QuizContactFormService
{
    public function processContactForm(array $data): void
    {
        $this->storeContact($data);
        $this->dispatchToCrm($data);
    }

    protected function storeContact(array $data): void
    {
        QuizContactForm::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
        ]);
    }

    protected function dispatchToCrm(array $data): void
    {
        SendLeadToCrm::dispatch([
            'name' => $data['name'],
            'lead_name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'comment' => $data['message'] ?? null,
            'utm_medium' => $data['utm_medium'] ?? null,
            'teg' => $data['teg'] ?? null,
            'status_id' => $data['status_id'] ?? null,
        ]);
    }
}
