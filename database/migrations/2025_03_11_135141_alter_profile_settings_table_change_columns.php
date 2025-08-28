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
        Schema::table('profile_settings', function (Blueprint $table) {
            // Change integer fields to VARCHAR (string) with appropriate length
            $table->string('secondary_phone_number', 20)->change();
            $table->string('primary_voice_number', 20)->nullable()->change();
            $table->string('secondary_voice_number', 50)->change();
            $table->string('fax_number', 50)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profile_settings', function (Blueprint $table) {
            // Revert back to integer (without length, as it's deprecated)
            $table->integer('secondary_phone_number')->change();
            $table->integer('primary_voice_number')->nullable()->change();
            $table->integer('secondary_voice_number')->change();
            $table->integer('fax_number')->change();
        });
    }
};
