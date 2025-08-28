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
        Schema::create('assistant', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('ssn')->unique();
            $table->date('dob');
            $table->integer('age')->nullable();
            $table->string('assistant_pin')->unique();
            $table->string('driver_license_number')->nullable();
            $table->string('home_address')->nullable();
            $table->string('payroll_number')->unique();
            $table->string('phone_number')->unique();
            $table->string('email')->unique();
            // $table->string('contract_document')->nullable();
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable();
            // $table->enum('salary_type', ['Hourly', 'Fixed']); // Added salary type field
            $table->tinyInteger('salary_type')->default(0)->comment('0 for Hourly, 1 for Fixed'); // Added comment
            $table->decimal('salary', 10, 2);
            // $table->string('picture')->nullable();
            $table->string('services_provided');
            $table->string('schedule')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assistant');
    }
};
