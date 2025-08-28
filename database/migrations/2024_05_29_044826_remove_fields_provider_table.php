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
        Schema::table('provider', function (Blueprint $table) {
            // Drop foreign key constraints
            $table->dropForeign(['vehicle_id']);
            $table->dropForeign(['driver_id']);
            $table->dropForeign(['assistant_id']);
            $table->dropForeign(['special_assistant_id']);

            // Drop the columns
            $table->dropColumn(['vehicle_id', 'driver_id', 'assistant_id', 'special_assistant_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('provider', function (Blueprint $table) {
            // Re-add the columns
            $table->unsignedBigInteger('vehicle_id')->nullable();
            $table->unsignedBigInteger('driver_id')->nullable();
            $table->unsignedBigInteger('assistant_id')->nullable();
            $table->unsignedBigInteger('special_assistant_id')->nullable();

            // Re-add foreign key constraints
            $table->foreign('vehicle_id')->references('id')->on('vehicles')->onDelete('set null');
            $table->foreign('driver_id')->references('id')->on('drivers')->onDelete('set null');
            $table->foreign('assistant_id')->references('id')->on('assistants')->onDelete('set null');
            $table->foreign('special_assistant_id')->references('id')->on('special_assistants')->onDelete('set null');
        });
    }
};
