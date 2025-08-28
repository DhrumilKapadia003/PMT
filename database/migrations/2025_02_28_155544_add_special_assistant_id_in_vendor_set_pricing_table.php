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
        Schema::table('vendor_set_pricing', function (Blueprint $table) {
            $table->integer('special_assistant_id')->unsigned()->nullable();
            $table->foreign('special_assistant_id')->references('id')->on('special_assistance')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendor_set_pricing', function (Blueprint $table) {
            //
        });
    }
};
