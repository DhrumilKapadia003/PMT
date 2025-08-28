<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * Event fired when job status is checked
 * 
 * This event is dispatched when a job's status is verified
 * or updated, allowing other parts of the system to react
 * to status changes.
 * 
 * @package App\Events
 * @author PMT Development Team
 * @version 1.0
 */
class JobStatusChecked
{
    use Dispatchable, SerializesModels;

    /**
     * The job instance being checked
     * 
     * @var mixed
     */
    public $job;

    /**
     * Constructor for JobStatusChecked event
     * 
     * @param mixed $job The job instance being checked
     */
    public function __construct($job)
    {
        $this->job = $job;
    }
}
