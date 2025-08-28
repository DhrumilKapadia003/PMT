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
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();
            $table->string('job_number')->nullable();
            $table->date('job_date');
            
            $table->integer('surge_status')->nullable();
            $table->double('surge_value')->nullable();
            $table->string('surge_type')->nullable();
            // $table->integer('customer_id')->unsigned();
            $table->integer('customer_id')->unsigned();
            $table->foreign('customer_id')->references('id')->on('customers');
            
            // $table->string('customer_first_name');
            // $table->string('customer_last_name')->nullable();
            // $table->string('customer_email');
            // $table->string('customer_phone_number')->nullable();

            $table->integer('service_id')->unsigned();
            $table->foreign('service_id')->references('id')->on('services');
            // $table->string('service_id');

            $table->string('customer_location')->nullable();
            $table->string('customer_lat')->nullable();
            $table->string('customer_lon')->nullable();

            $table->integer('category_id')->unsigned();
            $table->foreign('category_id')->references('id')->on('service_categories');

            $table->unsignedBigInteger('paid_id')->default(0);
            $table->integer('paid_status')->default(0);
            $table->string('request_status')->nullable();
            $table->integer('request_type')->default(0);
            $table->string('contact_name')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone_number')->nullable();
            $table->string('est_amount')->nullable();
            $table->string('est_distance')->nullable();
            $table->string('est_duration')->nullable();
            $table->string('est_amount_driver')->nullable();

            // $table->stri')->nullable();
            $table->string('car_brand')->nullable();
            $table->string('car_damage')->nullable();
            $table->string('comments_notes')->nullable();
            $table->string('location_details')->nullable();
            // $table->string('vehicle_information')->nullable();
            // $table->string('vehicle_type')->nullable();
            $table->integer('vehicle_id')->unsigned();
            $table->foreign('vehicle_id')->references('id')->on('vehicle');

            $table->string('location_type')->nullable();
            $table->double('drop_lat')->nullable();
            $table->double('drop_lon')->nullable();
            $table->text('drop_location')->nullable();
            $table->string('request_date')->nullable()->comment('User for scheduled booking.');
            $table->string('request_time')->nullable();
            $table->string('accept_time')->nullable();
            $table->string('start_time')->nullable()->comment('Start to service');
            $table->string('reach_time')->nullable();
            $table->string('service_start_time')->nullable();
            $table->string('service_end_time')->nullable();
            $table->integer('service_status');
            $table->integer('cancel_service_status');
            $table->integer('driver_id')->unsigned();
            $table->foreign('driver_id')->references('id')->on('drivers');
            // $table->string('driver_first_name');
            // $table->string('driver_last_name')->nullable();
            // $table->string('driver_email');
            // $table->string('driver_phone_number')->nullable();
            $table->double('total_distance', 8, 2)->default(0.00);
            $table->double('total_amount', 8, 2);
            $table->integer('unit_price');
            $table->integer('level_type')->default(0);
            $table->double('main_level_amount')->default(0);
            $table->double('sub_level_amount')->default(0);
            $table->double('visit_fare')->default(0);
            $table->integer('price_per_km');
            $table->double('site_commission', 8, 2);
            $table->double('extra_charge', 8, 2)->default(0.00);
            $table->double('misc_charge', 8, 2)->default(0.00);
            $table->float('driver_discount')->default(0);
            $table->double('distance_rate')->default(0);
            $table->tinyText('cancel_reason')->nullable();
            $table->integer('current_satus')->default(0);
            $table->integer('cancel_job_satus')->default(0);
            $table->integer('payment_satus');
            $table->string('currency')->default('USD');
            $table->string('card_number')->nullable();
            $table->string('payment_type');
            $table->float('balance_amount')->nullable();
            $table->string('strip_name')->nullable();
            $table->string('strip_id')->nullable();
            $table->text('stripe_token')->nullable();
            $table->string('language')->nullable();
            $table->string('provider_ids')->nullable();
            $table->string('sub_service')->nullable();
            $table->string('sub_service_ar')->nullable();
            $table->unsignedBigInteger('bank_state_id')->nullable();
            $table->integer('status')->default(1);
            // $table->string('vehicle_image')->nullable();
            // $table->string('vehicle_number')->nullable();
            // $table->text('vehicle_details')->nullable();
            $table->text('customer_signature')->nullable();

            $table->integer('coupon_id')->nullable()->unsigned();
            $table->foreign('coupon_id')->references('id')->on('promocodes');
           //$table->unsignedBigInteger('coupon_id')->nullable();
            // $table->string('promocode')->nullable();
            $table->float('promo_discount')->nullable();
            $table->integer('admin_cash')->default(0);
            $table->longText('special_instruction')->nullable();
            $table->double('cancellation_amount')->default(0);
            $table->double('cancellation_percentage')->default(0);
            $table->integer('refund_status')->default(0);
            $table->double('additional_amount')->default(0);
            $table->boolean('mark_paid')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
    }
};
