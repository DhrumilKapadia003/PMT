<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE jobs MODIFY COLUMN job_date TIMESTAMP NULL DEFAULT NULL');
        DB::statement('ALTER TABLE jobs MODIFY COLUMN start_date_time TIMESTAMP NULL DEFAULT NULL');
        DB::statement('ALTER TABLE jobs MODIFY COLUMN end_date_time TIMESTAMP NULL DEFAULT NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Provide the reverse operations if necessary
        // Example: DB::statement('ALTER TABLE jobs MODIFY COLUMN job_date DATETIME');
    }
};
