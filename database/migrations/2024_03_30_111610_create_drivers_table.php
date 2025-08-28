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
        Schema::create('drivers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('first_name',190);
            $table->string('last_name',190);
            $table->string('password',60)->nullable();
            $table->string('business_name',255)->nullable();
            $table->string('business_address',255)->nullable();
            $table->string('main_line_phone',255)->nullable();
            $table->string('business_tdlr',255)->nullable();
            $table->string('business_ein',255)->nullable();
            $table->string('agent_contact_info',255)->nullable();
            $table->text('hear_about_tug')->nullable();
            $table->text('request_territory')->nullable();
            $table->text('dispatch_system')->nullable();
            $table->string('year_business',255)->nullable();
            $table->string('electronic_signature',200)->nullable();
            $table->string('social_id',255)->nullable();
            $table->string('social_type',255)->nullable();
            $table->string('email', 190)->unique();
            $table->string('country_code', 5)->nullable();
            $table->string('phone_number',15);
            $table->date('birth_date')->nullable();
            $table->string('gender',10)->nullable();
            $table->string('driver_certificate',200)->nullable();
            $table->boolean('phone_verified')->nullable();
            $table->boolean('email_verified')->nullable();
            $table->text('service_ids')->nullable();
            $table->text('availble_slots')->nullable();
            $table->string('address',255)->nullable();
            $table->string('city',255)->nullable();
            $table->unsignedTinyInteger('state_id')->nullable();
            $table->unsignedTinyInteger('country_id')->nullable();
            $table->string('postal_code',10)->nullable();
            $table->string('device_type', 100)->default('Android')->nullable(); /// Android or IOS
            $table->text('device_token')->nullable();
            $table->string('login_token', 100)->nullable();
            $table->string('reset_pass_token', 100)->nullable();
            $table->unsignedTinyInteger('language')->nullable();
            $table->longText('service_description')->nullable();
            $table->unsignedInteger('currency')->nullable();
            $table->float('wallet_balance')->unsigned()->default(0);
            $table->dateTime('last_seen')->nullable();
            $table->unsignedInteger('login_status')->nullable();
            $table->string('payment_email', 160)->nullable();
            $table->string('account_holder_name')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('bank_location')->nullable();
            $table->string('bank_code', 25)->nullable();
            $table->string('bank_account_number', 25)->nullable();
            $table->text('profile_description')->nullable();
            $table->unsignedTinyInteger('status')->default(2);
            $table->text('check_all')->nullable();
            $table->unsignedInteger('bank_state_id')->nullable();
            $table->unsignedInteger('approv_status')->default(0);
            $table->timestamps();
            $table->string('referral_code')->nullable();
            $table->string('invite_code')->nullable();
            $table->string('salt')->nullable();
            $table->string('otp', 100)->nullable();
            $table->double('earn_cash')->default(0);
            $table->double('earnings')->default(0);
            $table->double('driver_paid')->default(0);
            $table->unsignedInteger('delete_status')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
