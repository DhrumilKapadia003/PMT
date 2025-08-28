<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVendorSetPricingTable extends Migration
{
    public function up()
    {
        Schema::create('vendor_set_pricing', function (Blueprint $table) {
            $table->id();
            $table->integer('provider_id')->unsigned()->nullable();
            $table->foreign('provider_id')->references('id')->on('provider')->onDelete('cascade');
            $table->integer('created_by')->unsigned()->nullable();
            $table->foreign('created_by')->references('id')->on('admin_users')->onDelete('cascade');
            $table->string('city')->nullable();
            $table->integer('service_id')->unsigned()->nullable();
            $table->foreign('service_id')->references('id')->on('services')->onDelete('cascade');
            $table->string('price_type')->nullable();
            $table->string('from')->nullable();
            $table->string('to')->nullable();
            $table->string('price', 10, 2)->nullable();
            $table->string('base_price', 10, 2)->nullable();
            $table->string('visit_price', 10, 2)->nullable();
            $table->string('price_per_mile', 10, 2)->nullable();
            $table->string('fixed_price', 10, 2)->nullable();
            $table->integer('status')->default(1)->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vendor_set_pricing');
    }
}
