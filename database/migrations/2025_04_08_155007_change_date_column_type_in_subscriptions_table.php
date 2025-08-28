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
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->string('start_date_time')->change();
            $table->string('end_date_time')->change();
            // $table->string('end_date_time')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
                $table->timestamp('start_date_time')->change();
            $table->timestamp('end_date_time')->change();
            // $table->timestamp('end_date_time')->change();
        });
    }
};
