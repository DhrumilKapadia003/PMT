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
        Schema::table('driver_location', function (Blueprint $table) {
            // Step 1: Drop the foreign key constraint
            $table->dropForeign(['driver_id']);

            // Step 2: Make driver_id nullable and ensure it is unsigned
            $table->unsignedInteger('driver_id')->nullable()->change();

            // Step 3: Re-add the foreign key constraint
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('driver_location', function (Blueprint $table) {
            // Revert changes - no specific rollback needed for column modifications
        });
    }
};
