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
        Schema::table('jobs', function (Blueprint $table) {
            $table->double('total_distance', 8, 2)->nullable()->change();
            $table->double('total_amount', 8, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->double('total_distance', 8, 2)->nullable(false)->change();
            $table->double('total_amount', 8, 2)->nullable(false)->change();
        });
    }
};
