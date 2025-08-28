<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Step 1: Drop foreign key constraint separately
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropForeign(['special_assistant_id']);
        });

        // Step 2: Then change the column type
        Schema::table('jobs', function (Blueprint $table) {
            $table->text('special_assistant_id')->change();
        });
    }

    public function down(): void
    {
        // Step 1: Change back to unsignedBigInteger
        Schema::table('jobs', function (Blueprint $table) {
            $table->unsignedBigInteger('special_assistant_id')->change();
        });

        // Step 2: Re-add the foreign key constraint
        Schema::table('jobs', function (Blueprint $table) {
            $table->foreign('special_assistant_id')->references('id')->on('special_assistance');
        });
    }
};
