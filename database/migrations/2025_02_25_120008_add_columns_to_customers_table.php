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
        Schema::table('customers', function (Blueprint $table) {
            $table->string('address_name')->nullable();
            $table->string('dob')->nullable();
            $table->string('insurance_plan')->nullable();
            $table->text('notes')->nullable();
            $table->string('ssn')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn([
                'address_name',
                'dob',
                'insurance_plan',
                'notes',
                'ssn',
            ]);
        });
    }
};
