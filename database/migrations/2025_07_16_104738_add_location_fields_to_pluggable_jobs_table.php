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
        Schema::table('pluggable_jobs', function (Blueprint $table) {
             $table->string('pickup_address')->nullable();
            $table->string('pickup_lat')->nullable();
            $table->string('pickup_lon')->nullable();
            // $table->string('drop_address')->nullable();
            $table->string('drop_lat')->nullable();
            $table->string('drop_lon')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pluggable_jobs', function (Blueprint $table) {
            //
        });
    }
};
