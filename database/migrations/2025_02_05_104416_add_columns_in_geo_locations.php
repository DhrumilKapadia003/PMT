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
            $table->renameColumn('location_name', 'address');
        });

        Schema::table('geo_locations', function (Blueprint $table) {
            $table->string('location_name')->nullable()->after('id');
            $table->boolean('status')->after('longitude');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('geo_locations', function (Blueprint $table) {
            $table->dropColumn('location_name');
        });

        Schema::table('geo_locations', function (Blueprint $table) {
            $table->renameColumn('address', 'location_name');
            $table->dropColumn('status');
        });
    }
};
