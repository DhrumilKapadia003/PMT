<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Console command to truncate multiple database tables
 * 
 * This command safely truncates multiple tables by temporarily
 * disabling foreign key constraints to avoid constraint violations.
 * 
 * @package App\Console\Commands
 * @author PMT Development Team
 * @version 1.0
 */
class TruncateTables extends Command
{
    /**
     * The console command signature
     * 
     * @var string
     */
    protected $signature = 'db:truncate-tables';

    /**
     * The console command description
     * 
     * @var string
     */
    protected $description = 'Truncate multiple tables without checking foreign key constraints';

    /**
     * Execute the console command
     * 
     * @return int Command exit code
     */
    public function handle()
    {
        $tables = [
            'assistant',
            'assistant_availability',
            'assistant_certificates',
            'assistant_feedback',
            'bank_details',
            'banners',
            'banner_categories',
            'cancellation_policies',
            'city',
            'city_pricing',
            'companies',
            'customers',
            'customer_feedbacks',
            'drivers',
            'driver_availability',
            'driver_documents',
            'driver_feedbacks',
            'driver_location',
            'driver_proofs',
            'driver_vehicle',
            'emergency_contacts',
            'failed_jobs',
            'fcm_tokens',
            'geo_locations',
            'inspection_answers',
            'inspection_form',
            'jobs',
            'job_location',
            'location_settings',
            'provider',
            'punch_report',
            'route',
            'services',
            'service_categories',
            'service_documents',
            'special_assistance',
            'subscriptions',
            'vehicle_category',
            'vendors',
            'vendor_pricing',
            'vendor_range_pricing',
            'vendor_service_price',
            'vendor_set_pricing',
            'vendor_time_distance_pricing',
            'working_hours'
        ];

        // Disable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS = 0;');

        foreach ($tables as $table) {
            DB::table($table)->truncate();
            $this->info("Truncated table: $table");
        }

        // Enable foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS = 1;');
    }
}
