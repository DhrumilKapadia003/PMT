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
            // Drop the existing foreign key constraint
            $table->dropForeign(['job_id']);

            // Add the foreign key with cascading delete
            $table->foreign('job_id', 'job_location_job_id_foreign')
                  ->references('id')->on('jobs')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_location', function (Blueprint $table) {
            // Drop the foreign key with cascading delete
            $table->dropForeign('job_location_job_id_foreign');

            // Add the foreign key back without cascading delete
            $table->foreign('job_id')
                  ->references('id')->on('jobs');
        });
    }
};
