<?php

namespace App\Listeners;

use App\Events\JobStatusChecked;
use Illuminate\Support\Facades\Log;

class LogJobStatus
{
    public function handle(JobStatusChecked $event)
    {
        // Log the job status
        Log::info('Job status checked: ', ['job' => $event->job]);
    }
}
