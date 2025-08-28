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
        Schema::create('assistant_availbility', function (Blueprint $table) {
            $table->increments('id');
            $table->BigInteger('assistant_id')->unsigned();
            $table->foreign('assistant_id')->references('id')->on('assistant');
            $table->integer('days');
            $table->time('start_time');
            $table->time('end_time');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assistant_availbility');
    }
};
