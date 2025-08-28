<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Job;
use App\Models\JobLocation;
use Illuminate\Support\Facades\DB;
use App\Models\Subscription;
use Illuminate\Support\Facades\Log; // ✅ Import Log

class GenerateSubscriptionJobs extends Command
{
    protected $signature = 'subscriptions:generate-jobs';
    protected $description = 'Generate new job entries for active subscriptions based on selected days';

    public function handle()
    {

        $today = Carbon::now()->startOfDay();
        $dayOfWeek = strtolower($today->format('l')); // e.g., monday, tuesday

        Log::channel('subscription')->info("📅 [{$today->toDateString()}] Subscription Job Generation Started");

        $subscriptions = Subscription::whereDate('start_date_time', '<=', $today)
            ->whereDate('end_date_time', '>=', $today)
            ->where($dayOfWeek, 1)
            ->get();

        foreach ($subscriptions as $subscription) {
            $originalJob = Job::find($subscription->job_id);

            if (!$originalJob) {
                $message = "⚠️ Original job not found for Subscription ID: {$subscription->id}";
                $this->warn($message);
                Log::channel('subscription')->warning($message);
                continue;
            }

            $existingJob = Job::whereDate('job_date', $today->toDateString())
                ->where('customer_id', $originalJob->customer_id)
                ->where('status', '!=', 2)
                ->first();
            // dd($existingJob);

            if (!$existingJob) {
                $newJob = Job::create([
                    'customer_id' => $originalJob->customer_id,
                    'service_id' => $originalJob->service_id,
                    'category_id' => $originalJob->category_id ?? null,
                    'vendor_id' => $originalJob->vendor_id,
                    'special_assistant_id' => $originalJob->special_assistant_id,
                    'route_id' => $originalJob->route_id,
                    'total_distance' => $originalJob->total_distance,
                    'total_amount' => $originalJob->total_amount,
                    'provider_ids' => $originalJob->provider_ids,
                    'created_by' => $originalJob->created_by,
                    'customer_lat' => $originalJob->customer_lat,
                    'customer_lon' => $originalJob->customer_lon,
                    'drop_lat' => $originalJob->drop_lat,
                    'drop_lon' => $originalJob->drop_lon,
                    'price' => $originalJob->price,
                    'is_it_subscription' => 1,
                    'pickup_address' => $originalJob->pickup_address,
                    'scheduled_time' => $originalJob->scheduled_time,
                    'total_charged' => $originalJob->total_charged,
                    'start_date_time' => $originalJob->start_date_time,
                    'end_date_time' => $originalJob->end_date_time,
                    'notes' => $originalJob->notes,
                    'status' => 10,
                    'job_date' => $today->toDateString(),
                    'description' => $originalJob->description ?? null,
                    'is_payment_recieved' => 0,
                    'otp' => rand(1000, 9999),
                    'parent_job_id' => $originalJob->id,
                ]);

                // dd($originalJob->id);
                $originalLocation = JobLocation::withTrashed()->where('job_id', $originalJob->id)->first();

                if ($originalLocation) {
                    JobLocation::create([
                        'job_id' => $newJob->id,
                        'pickup_address' => $originalLocation->pickup_address,
                        'drop_address' => $originalLocation->drop_address,
                        'pickup_lat' => $originalLocation->pickup_lat,
                        'pickup_long' => $originalLocation->pickup_long,
                        'drop_lat' => $originalLocation->drop_lat,
                        'drop_long' => $originalLocation->drop_long,
                    ]);
                } else {
                    Log::channel('subscription')->warning("⚠️ No job location found (including trashed) for original job ID: {$originalJob->id}");
                }



                $message = "✅ Job created (ID: {$newJob->id}) from Subscription ID: {$subscription->id}";
                $this->info($message);
                Log::channel('subscription')->info($message);
            } else {
                $message = "❌ Job already exists for Subscription ID: {$subscription->id}";
                $this->info($message);
                Log::channel('subscription')->info($message);
            }
        }

        $this->info("🎯 Subscription job generation completed.");
        Log::channel('subscription')->info("✅ Job generation command completed for: {$today->toDateString()}");
    }
}
