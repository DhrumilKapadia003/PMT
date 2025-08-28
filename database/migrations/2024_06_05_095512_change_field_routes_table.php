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
            // Remove foreign key constraints before dropping columns
            $table->dropForeign(['assistant_id']);
            $table->dropForeign(['job_id']);

            // Remove the specified columns
            $table->dropColumn([
                'assistant_id',
                'job_id',
                'pickup_address',
                'pickup_latitude',
                'pickup_longitude',
                'drop_address',
                'drop_latitude',
                'drop_longitude',
            ]);

            $table->integer('vehicle_id')->unsigned()->nullable();
            $table->integer('provider_id')->unsigned()->nullable();
            $table->string('pincode')->after('provider_id');

            $table->foreign('vehicle_id')->references('id')->on('vehicle')->onDelete('cascade');
            $table->foreign('provider_id')->references('id')->on('provider')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('route', function (Blueprint $table) {
            // Remove new columns and foreign key constraints
            $table->dropForeign(['vehicle_id']);
            $table->dropForeign(['provider_id']);
            $table->dropColumn(['vehicle_id', 'provider_id', 'pincode']);

            $table->foreign('assistant_id')->references('id')->on('assistants')->onDelete('cascade');
            $table->foreign('job_id')->references('id')->on('jobs')->onDelete('cascade');
        });
    }
};
