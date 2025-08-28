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
        Schema::table('vendors', function (Blueprint $table) {
            $table->enum('vendor_type', ['external', 'system'])->default('external')->after('name');
            $table->unsignedBigInteger('admin_vendor_id')->nullable()->after('vendor_type');
            $table->foreign('admin_vendor_id')->references('id')->on('vendors')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropForeign(['admin_vendor_id']);
            $table->dropColumn(['vendor_type', 'admin_vendor_id']);
        });
    }
};
