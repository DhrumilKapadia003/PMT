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
            // Drop the existing foreign key constraint
            $table->dropForeign(['route_id']);

            // Add the foreign key with cascading delete
            $table->foreign('route_id', 'jobs_route_id_foreign')
                  ->references('id')->on('route')
                  ->onDelete('cascade');
        });

        Schema::table('route', function (Blueprint $table) {
            // Drop the existing foreign key constraint
            $table->dropForeign(['driver_id']);

            // Add the foreign key with cascading delete
            $table->foreign('driver_id', 'route_driver_id_foreign')
                  ->references('id')->on('drivers')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs', function (Blueprint $table) {
            // Drop the foreign key with cascading delete
            $table->dropForeign('jobs_route_id_foreign');

            // Add the foreign key back without cascading delete
            $table->foreign('route_id')
                  ->references('id')->on('route');
        });

        Schema::table('route', function (Blueprint $table) {
            // Drop the foreign key with cascading delete
            $table->dropForeign('route_driver_id_foreign');

            // Add the foreign key back without cascading delete
            $table->foreign('driver_id')
                  ->references('id')->on('drivers');
        });
    }
};
