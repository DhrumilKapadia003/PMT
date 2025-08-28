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
            // Drop 'name' column if it exists
            $table->dropColumn('name');

            // Add 'current_latitude' and 'current_longitude' columns
            $table->decimal('current_latitude', 10, 7)->nullable();
            $table->decimal('current_longitude', 10, 7)->nullable();

            $table->integer('driver_id')->unsigned();
            $table->foreign('driver_id')->references('id')->on('drivers');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('driver_location', function (Blueprint $table) {
            // Drop 'current_latitude', 'current_longitude', and 'driver_id' columns
            $table->dropColumn('current_latitude');
            $table->dropColumn('current_longitude');
            $table->dropForeign(['driver_id']);
            $table->dropColumn('driver_id');
        });
    }
};
