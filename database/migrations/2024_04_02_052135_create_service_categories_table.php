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
        Schema::create('service_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('service_category_id')->nullable();
            $table->string('category_name');
            $table->string('category_name_french')->nullable();
            $table->string('category_name_spanish')->nullable();
            $table->string('category_name_swati')->nullable();
            $table->string('category_image')->nullable();
            $table->tinyInteger('category_type')->default(0)->comment('0 - no, 1 - yes');
            $table->tinyInteger('level_type')->comment('0 - no, 1 - yes')->nullable();
            $table->double('level_amount')->nullable();
            $table->integer('priority')->nullable();
            $table->unsignedTinyInteger('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_categories');
    }
};
