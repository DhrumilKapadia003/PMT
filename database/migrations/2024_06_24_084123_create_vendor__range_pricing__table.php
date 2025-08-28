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
        Schema::create('vendor_range_pricing', function (Blueprint $table) {
            $table->id();
            $table->BigInteger('vendor_id')->unsigned()->nullable();
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            $table->integer('special_assistant_id')->unsigned()->nullable();
            $table->foreign('special_assistant_id')->references('id')->on('special_assistance')->onDelete('cascade');
            $table->integer('from')->nullable();
            $table->integer('to')->nullable();
            $table->decimal('price', 8, 2)->nullable();
            $table->timestamps();
            $table->softdeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_range_pricing');
    }
};
