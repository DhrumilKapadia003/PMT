<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if the column already exists
        if (!Schema::hasColumn('profile_settings', 'business_type')) {
            Schema::table('profile_settings', function (Blueprint $table) {
                $table->string('business_type')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the column if it exists
        if (Schema::hasColumn('profile_settings', 'business_type')) {
            Schema::table('profile_settings', function (Blueprint $table) {
                $table->dropColumn('business_type');
            });
        }
    }
};