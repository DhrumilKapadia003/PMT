<?php

namespace App\Jobs;

use App\Services\FCMService;
use App\Models\Job;
use App\Models\Assistant;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use DB;
use Log;
use Carbon\Carbon;

class SendNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $jobId;
    public $changedFields;

    /**
     * Create a new job instance.
     *
     * @param  int  $jobId
     * @param  array $changedFields
     * @return void
     */
    public function __construct($jobId, array $changedFields = [])
    {
        $this->jobId = $jobId;
        $this->changedFields = is_array($changedFields) ? $changedFields : [];
    }


    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        \Log::info('SendNotificationJob started for job ID: ' . $this->jobId);

        $job = Job::with('route.driver')->findOrFail($this->jobId);
        $timezoneSetting = DB::table('profile_settings')->where('provider_id', $job->provider_ids)->first();
        $timezone = $timezoneSetting->time_zone ?? 'UTC';

        $datetimeUTC = Carbon::parse($job->job_date . ' ' . $job->scheduled_time, 'UTC')
            ->setTimezone($timezone);

        $jobDateFormatted = $datetimeUTC->format('d-m-Y');
        $scheduledTimeFormatted = $datetimeUTC->format('H:i:s');

        $title = !empty($this->changedFields) ? 'Updated Job Notification' : 'Scheduled Job Notification!';
        $bodyParts = [];

        foreach ($this->changedFields as $field => $value) {
            if ($field === 'enter_price') {
                continue; // Skip this field
            }

            switch ($field) {
                case 'pickup_address':
                    $bodyParts[] = "Pickup Address updated to: {$value}";
                    break;
                case 'scheduled_time':
                    $bodyParts[] = "Scheduled Time updated to: {$scheduledTimeFormatted}";
                    break;
                case 'job_date':
                    $bodyParts[] = "Job Date updated to: {$jobDateFormatted}";
                    break;
                case 'drop_locations':
                    $bodyParts[] = "Drop Location updated.";
                    break;
                default:
                    $bodyParts[] = ucfirst(str_replace('_', ' ', $field)) . " updated.";
                    break;
            }
        }


        if (empty($bodyParts)) {
            $routeName = $job->route?->name ?? 'N/A';
            $bodyParts[] = "Your Job Date is {$jobDateFormatted} On Schedule Job time: {$scheduledTimeFormatted} in Route: {$routeName}";
        }

        $body = implode("\n", $bodyParts);

        $dataPayload = [
            'job_id' => $job->id,
            'changed_fields' => $this->changedFields,
        ];

        // Send to assistant
        if (!empty($job->route?->assistant?->fcm_token)) {
            (new FCMService)->sendNotification(
                $job->route->assistant->fcm_token,
                $title,
                $body,
                $dataPayload
            );
        }

        // Send to driver
        if (!empty($job->route?->driver?->fcm_token)) {
            (new FCMService)->sendNotification(
                $job->route->driver->fcm_token,
                $title,
                $body,
                $dataPayload
            );
        }
    }
}
