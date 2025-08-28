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
        Schema::table('geo_locations', function (Blueprint $table) {
            $table->string('latitude')->change();
            $table->string('longitude')->change();
            $table->string('geo_fence')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('geo_locations', function (Blueprint $table) {
            $table->string('latitude')->change();
            $table->string('longitude')->change();
            $table->string('geo_fence')->change();
        });
    }
};
