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
        Schema::table('city_pricing', function (Blueprint $table) {
            $table->integer('created_by')->unsigned()->nullable();
            $table->foreign('created_by')->references('id')->on('admin_users');
        });                                                                     
    }                                                                                                                                                                                                                                                                                           

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('city_pricing', function (Blueprint $table) {
            $table->dropforeign('created_by');
        });
    }
};
