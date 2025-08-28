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
        Schema::table('route', function (Blueprint $table) {
            $table->BigInteger('assistant_id')->unsigned()->nullable();
            $table->foreign('assistant_id')->references('id')->on('assistant');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('route', function (Blueprint $table) {
           $table->dropforeign('assistant_id');
        });
    }
};
