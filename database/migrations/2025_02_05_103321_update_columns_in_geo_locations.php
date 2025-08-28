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
        Schema::table('geo_locations', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropForeign(['driver_id']);

            // Now drop the column
            $table->dropColumn('driver_id');

            // Add the new column with foreign key
            $table->unsignedInteger('created_by')->nullable();
            $table->foreign('created_by')->references('id')->on('admin_users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('geo_locations', function (Blueprint $table) {
            // Drop the new foreign key
            $table->dropForeign(['created_by']);

            // Drop the new column
            $table->dropColumn('created_by');

            // Re-add the old column and foreign key
            $table->unsignedInteger('driver_id')->nullable();
            $table->foreign('driver_id')->references('id')->on('drivers');
        });
    }
};

