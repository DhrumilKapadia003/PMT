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
        Schema::table('cancellation_policies', function (Blueprint $table) {
            // Modify columns to be nullable
            $table->string('type')->nullable()->change();
            $table->integer('cancelled_by')->nullable()->change();
            $table->integer('cancelled_by_id')->nullable()->change();
            $table->string('totle_charge')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cancellation_policies', function (Blueprint $table) {
            // Remove nullable property if rolling back
            $table->string('type')->nullable(false)->change();
            $table->integer('cancelled_by')->nullable(false)->change();
            $table->integer('cancelled_by_id')->nullable(false)->change();
            $table->string('totle_charge')->nullable()->change();
        });
    }
};
