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
        Schema::table('assistant', function (Blueprint $table) {
            $table->integer('special_assistant_id')->unsigned()->nullable();
            $table->foreign('special_assistant_id')->references('id')->on('special_assistance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assistant', function (Blueprint $table) {
            $table->dropForeign('special_assistant_id');
        });
    }
};
