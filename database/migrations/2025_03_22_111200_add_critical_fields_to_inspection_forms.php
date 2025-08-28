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
        Schema::table('inspection_form', function (Blueprint $table) {
            $table->boolean('is_critical')->default(0);
            $table->text('critical_checkbox_options')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspection_form', function (Blueprint $table) {
            $table->dropColumn(['is_critical', 'checkbox_critical']);
        });
    }
};
