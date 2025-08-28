<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->integer('vehicle_id')->unsigned()->nullable()->change();
            $table->integer('driver_id')->unsigned()->nullable()->change();
            $table->BigInteger('paid_id')->nullable()->change();
            $table->integer('paid_status')->nullable()->change();
            $table->integer('request_type')->nullable()->change();
            $table->integer('paid_status')->nullable()->change();
            $table->unsignedBigInteger('paid_id')->nullable()->change();
            $table->integer('request_type')->nullable()->change();
            $table->integer('paid_status')->nullable()->change();
            $table->integer('request_type')->nullable()->change();
            $table->integer('service_status')->nullable()->change();
            $table->integer('cancel_service_status')->nullable()->change();
            $table->double('total_distance', 8, 2)->nullable()->change();
            $table->double('total_amount', 8, 2)->nullable()->change();
            $table->integer('unit_price')->nullable()->change();
            $table->integer('level_type')->nullable()->change();
            $table->double('sub_level_amount')->nullable()->change();
            $table->double('main_level_amount')->nullable()->change();
            $table->double('visit_fare')->nullable()->change();
            $table->integer('price_per_km')->nullable()->change();
            $table->double('site_commission', 8, 2)->nullable()->change();
            $table->double('extra_charge', 8, 2)->nullable()->change();
            $table->double('misc_charge', 8, 2)->nullable()->change();
            $table->float('driver_discount')->nullable()->change();
            $table->double('distance_rate')->nullable()->change();
            $table->integer('current_satus')->nullable()->change();
            $table->integer('cancel_job_satus')->nullable()->change();
            $table->integer('payment_satus')->nullable()->change();
            $table->string('currency')->nullable()->change();
            $table->string('payment_type')->nullable()->change();
            $table->integer('status')->nullable()->change();
            $table->integer('admin_cash')->nullable()->change();
            $table->double('cancellation_amount')->nullable()->change();
            $table->double('cancellation_percentage')->nullable()->change();
            $table->integer('refund_status')->nullable()->change();
            $table->double('additional_amount')->nullable()->change();
            $table->boolean('mark_paid')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            // Revert changes - no specific rollback needed for column modifications
        });
    }
};
