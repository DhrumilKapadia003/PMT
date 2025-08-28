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
        Schema::table('special_assistance', function (Blueprint $table) {
            $table->integer('price_type')->nullable();
            $table->decimal('price',8,2)->nullable();
            $table->decimal('base_price', 8, 2)->nullable();
            $table->decimal('visit_price', 8, 2)->nullable();
            $table->decimal('price_per_mile', 8, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('special_assistance', function (Blueprint $table) {
            $table->dropcolums(['price','price_type','base_price','visit_price','price_per_mile']);
        });
    }
};
