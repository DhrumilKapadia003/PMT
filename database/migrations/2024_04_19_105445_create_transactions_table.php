<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            // $table->id();
            // $table->timestamps();

            $table->increments('id');
            $table->unsignedBigInteger('transaction_token');
            // $table->integer('customer_id')->nullable();
            // $table->integer('driver_id')->nullable();
            $table->unsignedInteger('customer_id')->nullable();
            $table->unsignedInteger('driver_id')->nullable();
            $table->string('transaction_type', 255);
            $table->dateTime('transaction_date')->nullable()->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->double('transaction_amount', 8, 2);
            $table->string('transaction_mode', 255);
            $table->string('card_number')->nullable();
            $table->text('transaction_notes')->nullable();
            $table->text('transaction_notes_ar')->nullable();
            $table->text('strip_response');
            $table->tinyInteger('transaction_status');
            $table->timestamps();
       


            // Foreign key constraints
            $table->foreign('customer_id')
                  ->references('id')
                  ->on('customers')
                  ->onDelete('set null')
                  ->onUpdate('cascade');

            $table->foreign('driver_id')
                  ->references('id')
                  ->on('drivers')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
