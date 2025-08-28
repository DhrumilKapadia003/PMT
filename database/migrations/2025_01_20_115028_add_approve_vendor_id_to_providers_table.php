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
        Schema::table('provider', function (Blueprint $table) {
            Schema::table('provider', function (Blueprint $table) {
                $table->string('approve_vendor_id')->nullable()->after('admin_id');
                $table->string('reject_vendor_id')->nullable()->after('approve_vendor_id');
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('provider', function (Blueprint $table) {
            $table->dropColumn('approve_vendor_id');
            $table->dropColumn('reject_vendor_id');
        });
    }
};