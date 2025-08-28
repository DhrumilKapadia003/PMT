<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Step 1: Clean up invalid references
        DB::table('route')
            ->whereNotNull('assistant_id')
            ->whereNotIn('assistant_id', function ($query) {
                $query->select('id')->from('drivers');
            })
            ->update(['assistant_id' => NULL]);

        // Step 2: Drop existing foreign key
        Schema::table('route', function (Blueprint $table) {
            $table->dropForeign(['assistant_id']);
        });

        // Step 3: Change the column type (if necessary)
        Schema::table('route', function (Blueprint $table) {
            $table->unsignedInteger('assistant_id')->nullable()->change(); // Example: Changing to unsignedBigInteger
        });

        // Step 4: Add new foreign key constraint
        Schema::table('route', function (Blueprint $table) {
            $table->foreign('assistant_id')
                ->references('id')
                ->on('drivers')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Step 1: Drop new foreign key
        Schema::table('route', function (Blueprint $table) {
            $table->dropForeign(['assistant_id']);
        });

        // Step 2: Restore the original column type (if changed)
        Schema::table('route', function (Blueprint $table) {
            $table->unsignedInteger('assistant_id')->nullable()->change(); // Reverting back to unsignedInteger
        });

        // Step 3: Add the original foreign key
        Schema::table('route', function (Blueprint $table) {
            $table->foreign('assistant_id')
                ->references('id')
                ->on('assistant')
                ->onDelete('cascade');
        });
    }
};
