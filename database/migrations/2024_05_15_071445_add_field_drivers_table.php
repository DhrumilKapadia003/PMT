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
            $table->dropColumn('approv_status');
            $table->dropColumn('earn_cash');
            $table->dropColumn('driver_paid');
            $table->dropColumn('delete_status');

            $table->string('middle_name')->default('');
            $table->string('ssn')->default('');
            $table->integer('age')->default(0);
            $table->string('driver_pin')->default('');
            $table->string('license_number')->default('');
            $table->date('expiry_date')->nullable();
            $table->string('payroll_number')->default('');
            $table->date('contract_start_date')->nullable();
            $table->date('contract_end_date')->nullable();
            $table->integer('working_hours')->default(0);
            $table->string('salary')->default('');
            $table->integer('service_id')->unsigned()->nullable();
            $table->foreign('service_id')->references('id')->on('services');
            $table->boolean('is_service_kids')->default(0);
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            $table->dropForeign(['service_id']);
            $table->dropColumn('middle_name');
            $table->dropColumn('ssn');
            $table->dropColumn('age');
            $table->dropColumn('driver_pin');
            $table->dropColumn('license_number');
            $table->dropColumn('expiry_date');
            $table->dropColumn('payroll_number');
            $table->dropColumn('contract_start_date');
            $table->dropColumn('contract_end_date');
            $table->dropColumn('salary');
            $table->dropColumn('service_id');
            $table->dropColumn('is_service_kids');
            $table->dropSoftDeletes();
        });
    }
};
