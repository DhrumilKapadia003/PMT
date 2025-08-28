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
        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign(['vendor_id']);

            // Modify the column to be nullable
            $table->unsignedBigInteger('vendor_id')->nullable()->change();

            // Re-add the foreign key constraint
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('set null');        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('companies', function (Blueprint $table) {
            $table->dropForeign(['vendor_id']);

            // Revert the column to NOT NULL
            $table->unsignedBigInteger('vendor_id')->nullable(false)->change();

            // Re-add the original foreign key constraint
            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
        });
    }
};
