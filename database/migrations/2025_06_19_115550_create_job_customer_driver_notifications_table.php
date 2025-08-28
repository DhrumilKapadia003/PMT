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
        Schema::create('job_customer_driver_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('job_id');
            $table->unsignedInteger('driver_id');
            $table->timestamp('sent_at')->nullable();
            $table->string('status', 20)->default('sent'); 
            $table->text('fcm_response')->nullable();

            $table->timestamps();
            $table->foreign('job_id')
                  ->references('id')->on('jobs')
                  ->onDelete('cascade');

            $table->foreign('driver_id')
                  ->references('id')->on('drivers')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_customer_driver_notifications');
    }
};
