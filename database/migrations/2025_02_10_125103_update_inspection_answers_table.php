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
        Schema::table('inspection_answers', function (Blueprint $table) {
            $table->dropForeign(['inspection_form_id']);
            $table->dropColumn('inspection_form_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inspection_answers', function (Blueprint $table) {
            $table->bigInteger('inspection_form_id')->unsigned()->nullable();
            $table->foreign('inspection_form_id')->references('id')->on('inspection_form')->onDelete('cascade');
        });
    }
};
