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
        Schema::create('banners', function (Blueprint $table) {
            $table->increments('id');
            // $table->id();
            $table->BigInteger('category_id')->unsigned();
            // Foreign key constraint
            $table->foreign('category_id')
            ->references('id')
            ->on('banner_categories')
            ->onDelete('cascade')
            ->onUpdate('cascade');
            $table->string('title', 120)->nullable();
            $table->longText('description')->nullable();
            $table->integer('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
