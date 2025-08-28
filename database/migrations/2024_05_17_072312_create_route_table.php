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

            // Add new columns with foreign key constraints
            $table->integer('vehicle_id')->unsigned()->nullable()->after('id');
            $table->integer('provider_id')->unsigned()->nullable()->after('vehicle_id');
            $table->string('pincode')->after('provider_id');

            // Adding foreign key constraints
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
            // Add the columns back
            $table->unsignedBigInteger('assistant_id')->after('id');
            $table->unsignedBigInteger('job_id')->after('assistant_id');
            $table->string('pickup_address')->after('job_id');
            $table->decimal('pickup_latitude', 10, 7)->after('pickup_address');
            $table->decimal('pickup_longitude', 10, 7)->after('pickup_latitude');
            $table->string('drop_address')->after('pickup_longitude');
            $table->decimal('drop_latitude', 10, 7)->after('drop_address');
            $table->decimal('drop_longitude', 10, 7)->after('drop_latitude');

            // Remove new columns and foreign key constraints
            $table->dropForeign(['vehicle_id']);
            $table->dropForeign(['provider_id']);
            $table->dropColumn(['vehicle_id', 'provider_id', 'pincode']);

            // Adding foreign key constraints back
            $table->foreign('assistant_id')->references('id')->on('assistants')->onDelete('cascade');
            $table->foreign('job_id')->references('id')->on('jobs')->onDelete('cascade');
        });
    }
};
