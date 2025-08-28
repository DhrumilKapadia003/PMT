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
        Schema::table('drivers', function (Blueprint $table) {
            $table->string('last_name')->nullable()->change();
            $table->string('email', 190)->nullable()->change();
            $table->string('driver_pin',190)->nullable()->change();
            $table->string('license_number',255)->nullable()->change();
            $table->string('payroll_number',255)->nullable()->change();
            $table->integer('working_hours')->nullable()->change();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->string('last_name')->nullable(false)->change();
            $table->string('email')->nullable(false)->change();
            $table->string('driver_pin')->nullable(false)->change();
            $table->string('license_number')->nullable(false)->change();
            $table->string('payroll_number')->nullable(false)->change();
            $table->integer('working_hours')->nullable(false)->change();
        });
    }
};
