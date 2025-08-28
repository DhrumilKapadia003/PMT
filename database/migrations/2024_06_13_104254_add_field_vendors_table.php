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
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('email')->nullable()->change();
            $table->string('number')->nullable()->change();
            $table->string('code')->nullable()->change();
            $table->string('agency')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->string('email')->nullable(false)->change();
            $table->string('number')->nullable(false)->change();
            $table->string('code')->nullable(false)->change();
            $table->string('agency')->nullable(false)->change();
        });
    }
};
