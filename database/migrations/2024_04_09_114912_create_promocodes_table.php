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
        Schema::create('promocodes', function (Blueprint $table) {
            $table->increments('id'); 
            $table->string('coupon_code', 10);
            $table->text('description');
            // $table->text('description_french');
            // $table->text('description_spanish');
            // $table->text('description_swati');
            $table->decimal('discount', 8, 2);
            $table->tinyInteger('discount_type')->nullable();
            $table->tinyInteger('validity');
            $table->date('activation_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->integer('usage_limit');
            $table->tinyInteger('status');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promocodes');
    }
};
