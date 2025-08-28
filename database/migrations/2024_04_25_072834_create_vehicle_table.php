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
        Schema::create('vehicle', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('category_id');

            // Foreign key constraint
            $table->foreign('category_id')
            ->references('id')
            ->on('vehicle_category')
            ->onDelete('cascade')
            ->onUpdate('cascade');

            $table->string('name', 120)->nullable();
            $table->string('transport_capacity', 120)->nullable();
            $table->string('towing_capacity', 120)->nullable();
            // $table->longText('description')->nullable();
            $table->integer('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicle');
    }
};
