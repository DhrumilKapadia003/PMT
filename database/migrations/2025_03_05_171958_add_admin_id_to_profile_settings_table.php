<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('profile_settings', function (Blueprint $table) {
            $table->integer('admin_id')->unsigned()->after('vendor_id')->nullable();
            $table->foreign('admin_id')->references('id')->on('admin_users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::table('profile_settings', function (Blueprint $table) {
            // Revert changes - no specific rollback needed for column modifications
        });
    }
};
