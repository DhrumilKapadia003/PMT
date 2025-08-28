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
        Schema::table('assistant_availbility', function (Blueprint $table) {
            $table->integer('from_day')->after('days')->nullable(); 
            $table->integer('to_day')->after('from_day')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assistant_availbility', function (Blueprint $table) {
            $table->dropColumn(['from_day', 'to_day']);
        });
    }
};

