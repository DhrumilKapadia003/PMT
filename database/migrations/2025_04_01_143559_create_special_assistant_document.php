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
        Schema::create('special_assistant_document', function (Blueprint $table) {
            $table->id();
            $table->string('document_need_for')->nullable();
            $table->integer('document_id')->nullable();
            $table->integer('special_assistant_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('special_assistant_document');
    }
};
