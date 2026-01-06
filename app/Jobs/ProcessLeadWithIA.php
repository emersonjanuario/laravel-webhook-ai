<?php

namespace App\Jobs;

use App\Models\Lead;
use App\Services\IAService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessLeadWithIA implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public Lead $lead)
    {
    }

    public function handle(): void
    {
        $iaService = new IAService();
        $analysis = $iaService->analyzeLead($this->lead->message);

        $this->lead->update([
            'classification'     => $analysis['classification'],
            'summary'            => $analysis['summary'],
            'suggested_response' => $analysis['suggested_response'],
            'status'             => 'processed',
        ]);
    }
}
