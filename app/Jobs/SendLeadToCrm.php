<?php

namespace App\Jobs;

use App\Services\CrmService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SendLeadToCrm implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $leadData;

    public function __construct(array $leadData)
    {
        $this->leadData = $leadData;
    }

    public function handle(CrmService $crmService): void
    {
        $crmService->createLead($this->leadData);
    }
}
