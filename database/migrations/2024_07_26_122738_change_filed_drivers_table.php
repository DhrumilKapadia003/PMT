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
        Schema::table('drivers', function (Blueprint $table) {
            // Set 'salary' to nullable and provide a default value
            $table->string('salary')->nullable()->default('')->change();
            
            // Set 'salary_type' to nullable and provide a default value
            $table->string('salary_type')->nullable()->default('')->change();

            // Set 'licence_expiry_date' to nullable
            $table->date('expiry_date')->nullable()->change();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            // Revert the changes made in the up() method
            $table->double('salary')->default(0)->change();
            $table->stirng('salary_type')->default('')->change();
            $table->date('expiry_date')->nullable(false)->change();
            
            // Add any additional fields or modifications to revert as needed
        });
    }
};
