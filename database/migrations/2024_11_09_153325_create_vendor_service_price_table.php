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
        Schema::create('vendor_service_price', function (Blueprint $table) {
            $table->id();

            $table->BigInteger('vendor_id')->unsigned()->nullable();
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            
            $table->integer('special_assistant_id')->unsigned()->nullable();
            $table->foreign('special_assistant_id')->references('id')->on('special_assistance')->onDelete('cascade');
            
            $table->integer('city_id')->unsigned()->nullable();
            $table->foreign('city_id')->references('id')->on('city');

            
            $table->integer('service_id')->unsigned()->nullable();
            $table->foreign('service_id')->references('id')->on('services');
            
            $table->string('price_type')->nullable();
            
            $table->decimal('price', 8, 2)->nullable();
            $table->decimal('base_price', 8, 2)->nullable();
            $table->decimal('visit_price', 8, 2)->nullable();
            $table->decimal('price_per_mile', 8, 2)->nullable();
            
            $table->integer('from')->nullable();
            $table->integer('to')->nullable();
 
            $table->timestamps();
            $table->softdeletes();


            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_service_price');
    }
};
