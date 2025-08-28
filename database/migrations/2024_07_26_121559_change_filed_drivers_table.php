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
            // Set 'phone_verified' to nullable and provide a default value
            $table->boolean('phone_verified')->nullable()->default(false)->change();
            
            // Set 'email_verified' to nullable and provide a default value
            $table->boolean('email_verified')->nullable()->default(false)->change();

            // Set 'login_status' to nullable and provide a default value
            $table->unsignedInteger('login_status')->nullable()->default(0)->change();

            // Set 'wallet_balance' to nullable and provide a default value
            $table->float('wallet_balance')->nullable()->default(0)->change();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('drivers', function (Blueprint $table) {
            // Revert the changes made in the up() method
            $table->boolean('phone_verified')->default(false)->change();
            $table->boolean('email_verified')->default(false)->change();
            $table->unsignedInteger('login_status')->default(0)->change();
            $table->float('wallet_balance')->default(0)->change();
        });
    }
};
