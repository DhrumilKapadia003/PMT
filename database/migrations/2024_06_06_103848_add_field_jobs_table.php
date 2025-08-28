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
            $table->time('priority_time')->nullable();
            $table->string('priority')->nullable();
            $table->time('requsted_pu_time')->nullable();
            $table->string('pickup_address')->nullable();
            $table->integer('special_assistant_id')->unsigned()->nullable();
            $table->foreign('special_assistant_id')->references('id')->on('special_assistance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            $table->dropcolumns(['priority_time','requsted_pu_time','pickup_address','priority']);
            $table->dropforeign('special_assistant_id');
        });
    }
};