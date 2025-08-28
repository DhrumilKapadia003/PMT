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
            $table->text('provider_selected_service_categories')->nullable();
            $table->text('provider_selected_services')->nullable();
            $table->text('provider_selected_certificates')->nullable();
            $table->text('provider_selected_special_assistants')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('provider', function (Blueprint $table) {
            $table->dropColumn('provider_selected_service_categories');
            $table->dropColumn('provider_selected_services');
            $table->dropColumn('provider_selected_certificates');
            $table->dropColumn('provider_selected_special_assistants');
        });
    }
};
