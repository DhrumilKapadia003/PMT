<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profile_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('provider_id')->unsigned()->nullable();
            $table->foreign('provider_id')->references('id')->on('provider')->onDelete('cascade');
            $table->string('provider_name')->nullable();
            $table->integer('primary_phone_number');
            $table->integer('secondary_phone_number')->nullable();
            $table->integer('primary_voice_number')->nullable();
            $table->integer('secondary_voice_number')->nullable();
            $table->string('primary_email_address');
            $table->string('secondary_email_address')->nullable();
            $table->integer('fax_number')->nullable();
            $table->string('medicaid_id')->nullable();
            $table->string('tax_id');
            $table->string('npi_number');
            $table->text('description')->nullable();
            $table->string('logo')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('currency_format')->nullable();
            $table->decimal('tax_rate', 5, 2)->nullable();
            $table->text('billing_address')->nullable();
            $table->string('language')->nullable();
            $table->string('date_format')->nullable();
            $table->string('time_format')->nullable();
            $table->string('time_zone')->nullable();
            $table->string('zipcode')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_settings');
    }
};