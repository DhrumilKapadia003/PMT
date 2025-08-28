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
        Schema::table('jobs', function (Blueprint $table) {
            $table->string('calculated_base_price')->nullable();
            $table->string('final_price')->nullable();
            $table->string('special_assistant_price')->nullable();
            $table->string('pricing_type')->nullable();
            $table->string('from')->nullable();
            $table->string('to')->nullable();
            $table->string('price_per_mile')->nullable();
            $table->string('fixed_price')->nullable();
            $table->string('visit_price')->nullable();
            $table->string('base_price_raw')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            //
        });
    }
};
