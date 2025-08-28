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
        Schema::create('assistant_certificates', function (Blueprint $table) {
            $table->id();
            $table->BigInteger('assistant_id')->unsigned()->nullable();
            $table->foreign('assistant_id')->references('id')->on('assistant');
            $table->string('name')->default('');
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assistant_certificates');
    }
};
