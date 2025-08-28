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
        Schema::create('emergency_contacts', function (Blueprint $table) {
            $table->id();
            $table->integer('customer_id')->unsigned();
            // $table->unsignedBigInteger('driver_id')->nullable();
            $table->integer('driver_id')->unsigned();
            $table->string('contact_name', 190)->nullable();
            $table->string('phone_number', 255);
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

              // Adding foreign key constraints
              $table->foreign('customer_id')->references('id')->on('customers');
              $table->foreign('driver_id')->references('id')->on('drivers');
          
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('emergency_contacts');
    }
};
