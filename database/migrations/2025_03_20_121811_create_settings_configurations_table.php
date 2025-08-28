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
        Schema::create('settings_configurations', function (Blueprint $table) {
            $table->id(); // Auto-increment primary key
            $table->string('type')->unique(); // Unique setting type (admin_commission, etc.)
            $table->double('value')->default(0); // Value stored as double
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings_configurations');
    }
};
