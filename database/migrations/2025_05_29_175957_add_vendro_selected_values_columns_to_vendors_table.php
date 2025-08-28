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
            $table->text('vendor_selected_service_categories')->nullable();
            $table->text('vendor_selected_services')->nullable();
            $table->text('vendor_selected_certificates')->nullable();
            $table->text('vendor_selected_special_assistants')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn('vendor_selected_service_categories');
            $table->dropColumn('vendor_selected_services');
            $table->dropColumn('vendor_selected_certificates');
            $table->dropColumn('vendor_selected_special_assistants');
        });
    }
};
