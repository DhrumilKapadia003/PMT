<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

/**
 * Maintenance Controller for database maintenance operations
 * 
 * This controller handles various maintenance tasks including
 * table truncation and data cleanup operations.
 * 
 * @package App\Http\Controllers
 * @author PMT Development Team
 * @version 1.0
 */
class MaintenanceController extends Controller
{
    /**
     * Truncate all application tables for maintenance
     * 
     * This method safely truncates all tables by temporarily
     * disabling foreign key constraints to avoid constraint violations.
     * 
     * @return \Illuminate\Http\JsonResponse
     */
    public function truncateTables()
    {
        try {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');

            DB::table('activations')->truncate();
            DB::table('activity_log')->truncate();
            DB::table('admin_activations')->truncate();
            DB::table('admin_password_resets')->truncate();
            DB::table('admin_users')->where('id', '!=', 1)->delete();
            DB::table('assistant')->truncate();
            DB::table('assistant_availbility')->truncate();
            DB::table('assistant_certificates')->truncate();
            DB::table('assistant_feedback')->truncate();
            DB::table('audits')->truncate();
            DB::table('bank_details')->truncate();
            DB::table('banners')->truncate();
            DB::table('banner_categories')->truncate();
            DB::table('cancellation_policies')->truncate();
            DB::table('city')->truncate();
            DB::table('city_pricing')->truncate();
            DB::table('companies')->truncate();
            DB::table('customers')->truncate();
            DB::table('customer_complain')->truncate();
            DB::table('customer_feedbacks')->truncate();
            DB::table('customer_locations')->truncate();
            DB::table('customer_notification_history')->truncate();
            DB::table('dashboard')->truncate();
            DB::table('drivers')->truncate();
            DB::table('driver_availiblity')->truncate();
            DB::table('driver_documents')->truncate();
            DB::table('driver_feedbacks')->truncate();
            DB::table('driver_location')->truncate();
            DB::table('driver_proofs')->truncate();
            // DB::table('driver_vehicle')->truncate();
            DB::table('emergency_contacts')->truncate();
            DB::table('failed_jobs')->truncate();
            DB::table('fcm_tokens')->truncate();
            DB::table('geo_locations')->truncate();
            DB::table('inspection_answers')->truncate();
            DB::table('inspection_form')->truncate();
            DB::table('invoices')->truncate();
            DB::table('jobs')->truncate();
            DB::table('job_customer_driver_notifications')->truncate();
            DB::table('job_location')->truncate();
            DB::table('location_settings')->truncate();
            DB::table('media')->truncate();
            DB::table('new_notification_settings')->truncate();
            DB::table('notifications')->truncate();
            DB::table('password_reset_tokens')->truncate();
            DB::table('profile_settings')->truncate();
            DB::table('promocodes')->truncate();
            DB::table('provider')->truncate();
            DB::table('punch_report')->truncate();
            DB::table('route')->truncate();
            DB::table('services')->truncate();
            DB::table('service_categories')->truncate();
            DB::table('service_documents')->truncate();
            DB::table('settings_configurations')->truncate();
            DB::table('special_assistance')->truncate();
            DB::table('special_assistant_document')->truncate();
            DB::table('subscriptions')->truncate();
            DB::table('transactions')->truncate();
            DB::table('translations')->truncate();
            DB::table('users')->truncate();
            DB::table('user_document_upload')->truncate();
            DB::table('vehicle')->truncate();
            DB::table('vehicle_category')->truncate();
            DB::table('vehicle_locations')->truncate();
            DB::table('vehicle_proof')->truncate();
            DB::table('vendors')->truncate();
            DB::table('vendor_pricing')->truncate();
            DB::table('vendor_range_pricing')->truncate();
            DB::table('vendor_service_price')->truncate();
            DB::table('vendor_set_pricing')->truncate();
            DB::table('vendor_time_distance_pricing')->truncate();
            DB::table('working_hours')->truncate();

            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            return response()->json([
                'status' => 'success',
                'message' => 'jobs, vendors, and providers tables truncated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
