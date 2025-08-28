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
        Schema::table('vehicle', function (Blueprint $table) {
            $table->string('make')->default('');
            $table->string('model')->default(''); 
            $table->string('license_plate_number')->default('');
            $table->date('license_expiry_date')->nullable();
            $table->BigInteger('vendors_id')->unsigned()->nullable();
            $table->foreign('vendors_id')->references('id')->on('vendors');
            $table->string('garaging_site')->default('');
            $table->time('active_time')->nullable();;
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle', function (Blueprint $table) {
            $table->dropColumn('make');
            $table->dropColumn('model');
            $table->dropColumn('license_plate_number');
            $table->dropColumn('license_expiry_date');
            $table->dropForeign(['vendors_id']);
            $table->dropColumn('garaging_site');
            $table->dropColumn('active_time');
        });
    }
};
