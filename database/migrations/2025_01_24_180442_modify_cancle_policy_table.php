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
            $table->string('time_base_hour')->nullable()->after('type');
            $table->string('time_base_minutes')->nullable()->after('time_base_hour');
            $table->timestamp('job_cancel_time')->nullable()->after('status');
            $table->renameColumn('hours', 'fixed_amount_hour');
            $table->renameColumn('minutes', 'fixed_amount_minutes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cancellation_policies', function (Blueprint $table) {
            if (Schema::hasColumn('cancellation_policies', 'job_cancel_time')) {
                $table->dropColumn('job_cancel_time');
            }

            if (Schema::hasColumn('cancellation_policies', 'time_base_hour')) {
                $table->dropColumn('time_base_hour');
            }
            if (Schema::hasColumn('cancellation_policies', 'time_base_minutes')) {
                $table->dropColumn('time_base_minutes');
            }

            if (Schema::hasColumn('cancellation_policies', 'fixed_amount_hour')) {
                $table->dropColumn('fixed_amount_hour');
            }

            if (Schema::hasColumn('cancellation_policies', 'fixed_amount_minutes')) {
                $table->dropColumn('fixed_amount_minutes');
            }

        });
    }
};
