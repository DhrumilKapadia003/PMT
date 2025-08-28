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
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('vendor_id');
            $table->integer('provider_id')->unsigned()->nullable();
            $table->foreign('provider_id')->references('id')->on('provider')->onDelete('cascade');
            $table->string('address_for_the_business')->nullable();
            $table->string('address_line_2')->nullable();
            $table->string('phone_number')->nullable();
            $table->string('vendor_account_manager')->nullable();
            $table->string('email_address')->nullable();
            $table->string('fax_number')->nullable();
            $table->string('state_of_operation')->nullable();
            $table->string('created_by')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();

            $table->foreign('vendor_id')
                ->references('id')
                ->on('vendors')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
