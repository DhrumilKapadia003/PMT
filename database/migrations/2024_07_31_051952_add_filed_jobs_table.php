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
            $table->time('ride_start_time')->nullable();
            $table->time('ride_arrived_time')->nullable();
            $table->time('ride_end_time')->nullable();
            $table->integer('total_ride_time')->nullable(); 
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropColumn(['ride_start_time', 'ride_arrived_time', 'ride_end_time', 'total_ride_time']);
        });
    }
};