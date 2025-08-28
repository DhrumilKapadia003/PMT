<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToVehicleTable extends Migration
{
    public function up()
    {
        Schema::table('vehicle', function (Blueprint $table) {
            $table->string('number')->nullable();
            $table->integer('year_of_make')->nullable();
            $table->string('vehicle_type', 50)->nullable();
            $table->string('vin_number', 50)->nullable();
        });
    }

    public function down()
    {
        Schema::table('vehicle', function (Blueprint $table) {
            $table->dropColumn('number');
            $table->dropColumn('year_of_make');
            $table->dropColumn('vehicle_type');
            $table->dropColumn('vin_number');
        });
    }
}
