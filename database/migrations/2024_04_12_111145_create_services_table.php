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
        Schema::create('services', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('category_id');
            $table->string('service_name')->nullable();
            $table->string('service_name_french')->nullable();
            $table->string('service_name_spanish')->nullable();
            $table->string('service_name_swati')->nullable();
            $table->string('service_image')->default('');
            $table->float('fixed_fare')->default(0);
            $table->float('base_fare')->default(0);
            $table->float('visit_fare')->default(0);
            $table->float('price_per_hour')->default(0);
            $table->float('price_per_km')->default(0);
            $table->float('price_per_min')->default(0);
            $table->float('user_cancellation_charge')->default(0);
            $table->integer('user_cancellation_time')->nullable();
            $table->float('admin_commission')->default(0);
            $table->integer('surge_price');
            $table->string('start_time')->nullable();
            $table->string('end_time')->nullable();
            $table->string('surge_type')->nullable();
            $table->integer('surge_value')->nullable();
            $table->tinyInteger('amount_type')->default(1)->comment('1- Fixed, 2- hourly, 3- Time & Distance');
            $table->float('night_surcharge')->default(2);
            $table->time('night_surcharge_start')->nullable();
            $table->time('night_surcharge_stop')->nullable();
            $table->float('night_surchare_rate')->default(0);
            $table->tinyInteger('peektime_surcharge')->default(2);
            $table->time('monday_start_time')->nullable();
            $table->time('monday_stop_time')->nullable();
            $table->float('monday_surcharge')->nullable();
            $table->time('tuesday_start_time')->nullable();
            $table->time('tuesday_stop_time')->nullable();
            $table->float('tuesday_surcharge')->nullable();
            $table->time('wednesday_start_time')->nullable();
            $table->time('wednesday_stop_time')->nullable();
            $table->float('wednesday_surcharge')->nullable();
            $table->time('thursday_start_time')->nullable();
            $table->time('thursday_stop_time')->nullable();
            $table->float('thursday_surcharge')->nullable();
            $table->time('friday_start_time')->nullable();
            $table->time('friday_stop_time')->nullable();
            $table->float('friday_surcharge')->nullable();
            $table->time('saturday_start_time')->nullable();
            $table->time('saturday_stop_time')->nullable();
            $table->float('saturday_surcharge')->nullable();
            $table->time('sunday_start_time')->nullable();
            $table->time('sunday_stop_time')->nullable();
            $table->float('sunday_surcharge')->nullable();
            $table->unsignedTinyInteger('status');
            $table->integer('has_level')->default(0);
            $table->integer('Level_entry')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
