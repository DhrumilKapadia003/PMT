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
        Schema::create('customers', function (Blueprint $table) {

            $table->increments('id');
            $table->string('first_name',190);
            $table->string('last_name',190);
            $table->string('password',60)->nullable();
            $table->string('social_id',255)->nullable();
            $table->string('social_type',255)->nullable();
            $table->string('avatar',255)->nullable();
            $table->string('email', 190)->unique();
            $table->string('country_code', 5)->nullable();
            $table->string('phone_number',15);
            $table->date('birth_date')->nullable();
            $table->string('gender',10)->nullable();
            $table->boolean('phone_verified')->nullable();
            $table->boolean('email_verified')->nullable();
            $table->string('address',255)->nullable();
            $table->string('city',255)->nullable();
            $table->unsignedTinyInteger('state_id')->nullable();
            $table->unsignedTinyInteger('country_id')->nullable();
            $table->string('postal_code',10)->nullable();
            $table->string('device_type', 100)->default('Android')->nullable(); /// Android or IOS
            $table->string('device_token', 100)->nullable();
            $table->string('login_token', 100)->nullable();
            $table->string('reset_pass_token', 100)->nullable();
            $table->unsignedTinyInteger('language')->nullable();
            $table->unsignedTinyInteger('currency')->nullable();
            $table->float('wallet_balance')->default(0)->nullable();
            $table->dateTime('last_seen')->nullable();
            $table->unsignedTinyInteger('login_status')->nullable();
            $table->unsignedTinyInteger('status')->default(1)->nullable();
            $table->timestamps();
            $table->string('referral_code',255)->nullable();
            $table->string('invite_code',255)->nullable();
            $table->string('salt',255)->nullable();
            $table->string('otp',100)->nullable();
            $table->string('strip_id',100)->nullable();
            $table->integer('delete_status')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
