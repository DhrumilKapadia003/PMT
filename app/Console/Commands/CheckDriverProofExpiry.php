<?php

namespace App\Console\Commands;

use App\Models\Driver;
use App\Models\DriverProof;
use Illuminate\Console\Command;
use Log;

class CheckDriverProofExpiry extends Command
{
    protected $signature = 'driver:check-expiry';
    protected $description = 'Check for expired driver proofs and update service assignments';

    public function handle()
    {
        $logFile = storage_path('logs/cron_job.log'); // Define a separate log file

        // Clear old log data (overwrite file)
        file_put_contents($logFile, "==== Cron Job Running at " . now() . " ====\n");

        $expiredProofs = DriverProof::where('expiry_date', '<', now())->get();

        foreach ($expiredProofs as $proof) {
            $driver = Driver::find($proof->driver_id);
            if (!$driver) continue;

            $services = explode(',', $driver->service_ids);
            $expiredServices = explode(',', $driver->expired_services);

            // Find services linked to the expired document
            $linkedServices = \DB::table('service_documents')
                ->where('document_id', $proof->document_id)
                ->pluck('service_id')
                ->toArray();

            // **Filter only services actually used by the driver**
            $servicesToExpire = array_intersect($linkedServices, $services);

            // Append new logs (overwrite old log file each time)
            file_put_contents($logFile, "Driver ID: {$driver->id} - Used Services: " . implode(',', $services) . "\n", FILE_APPEND);
            file_put_contents($logFile, "Driver ID: {$driver->id} - Services to Expire: " . implode(',', $servicesToExpire) . "\n", FILE_APPEND);

            // Remove expired services from active service_ids
            $updatedServices = array_diff($services, $servicesToExpire);
            $newExpiredServices = array_unique(array_filter(array_merge($expiredServices, $servicesToExpire)));

            file_put_contents($logFile, "Driver ID: {$driver->id} - Updated Services: " . implode(',', $updatedServices) . "\n", FILE_APPEND);
            file_put_contents($logFile, "Driver ID: {$driver->id} - New Expired Services: " . implode(',', $newExpiredServices) . "\n", FILE_APPEND);

            // Update driver record
            $driver->service_ids = implode(',', $updatedServices);
            $driver->expired_services = implode(',', $newExpiredServices);
            $driver->save();
        }

        file_put_contents($logFile, "==== Cron Job Finished ====\n", FILE_APPEND);
    }

}