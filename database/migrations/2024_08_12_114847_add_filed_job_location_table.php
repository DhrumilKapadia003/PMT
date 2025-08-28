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
        Schema::table('job_location', function (Blueprint $table) {
            $table->string('pickup_lat')->nullable();
            $table->string('pickup_long')->nullable();
            $table->string('drop_lat')->nullable();
            $table->string('drop_long')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_location', function (Blueprint $table) {
            $table->dropColumn(['pickup_lat', 'pickup_long', 'drop_lat', 'drop_long']);
        });
    }
};