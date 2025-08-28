<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Job;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CreateDailySubscriptionJobs extends Command
{
    protected $signature = 'subscriptions:create-daily-jobs';
    protected $description = 'Create new job entries for active subscriptions based on selected days';

    public function handle()
    {
        $today = Carbon::now()->startOfDay();
        $dayOfWeek = strtolower($today->format('l')); // Example: 'monday', 'tuesday'

        // Fetch all subscription jobs where today falls within the scheduled period
        $subscriptions = DB::table('subscriptions')
            ->whereDate('start_date_time', '<=', $today)
            ->whereDate('end_date_time', '>=', $today)
            ->where($dayOfWeek, 1) // Check if today is selected
            ->get();

        foreach ($subscriptions as $subscription) {
            $existingJob = Job::where('job_date', $today->toDateString())
                ->where('id', $subscription->job_id)
                ->exists();

            if (!$existingJob) {
                // Get original job details
                $originalJob = Job::find($subscription->job_id);

                if ($originalJob) {
                    Job::create([
                        'customer_id' => $originalJob->customer_id,
                        'service_id' => $originalJob->service_id,
                        'category_id' => $originalJob->category_id,
                        'vendor_id' => $originalJob->vendor_id,
                        'special_assistant_id' => $originalJob->special_assistant_id,
                        'route_id' => $originalJob->route_id,
                        'total_distance' => $originalJob->total_distance,
                        'total_amount' => $originalJob->total_amount,
                        'provider_ids' => $originalJob->provider_ids,
                        'created_by' => $originalJob->created_by,
                        'status' => 11,
                        'job_date' => $today->toDateString(),
                        'description' => $originalJob->description ?? '',
                        'is_payment_recieved' => $originalJob->is_payment_recieved ?? 0,
                        'document_url' => $originalJob->document_url ?? "",
                    ]);

                    $this->info("Job created for subscription ID: {$subscription->id} on {$today->toDateString()}");
                }
            }
        }
    }
}
