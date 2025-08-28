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
        Schema::table('vehicle', function (Blueprint $table) {
            // Drop the existing foreign key constraint
            $table->dropForeign(['driver_id']);

            // Add the foreign key with cascading delete
            $table->foreign('driver_id', 'vehicle_driver_id_foreign')
                  ->references('id')->on('drivers')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle', function (Blueprint $table) {
            // Drop the foreign key with cascading delete
            $table->dropForeign('vehicle_driver_id_foreign');

            // Add the foreign key back without cascading delete
            $table->foreign('driver_id')
                  ->references('id')->on('drivers');
        });
    }
};
