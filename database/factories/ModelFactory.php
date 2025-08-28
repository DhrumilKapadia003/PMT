<?php

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(Brackets\AdminAuth\Models\AdminUser::class, function (Faker\Generator $faker) {
    return [
        'first_name' => $faker->firstName,
        'last_name' => $faker->lastName,
        'email' => $faker->email,
        'password' => bcrypt($faker->password),
        'remember_token' => null,
        'activated' => true,
        'forbidden' => $faker->boolean(),
        'language' => 'en',
        'deleted_at' => null,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'last_login_at' => $faker->dateTime,
        
    ];
});/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Customer::class, static function (Faker\Generator $faker) {
    return [
        'first_name' => $faker->firstName,
        'last_name' => $faker->lastName,
        'password' => bcrypt($faker->password),
        'social_id' => $faker->sentence,
        'social_type' => $faker->sentence,
        'avatar' => $faker->sentence,
        'email' => $faker->email,
        'country_code' => $faker->sentence,
        'phone_number' => $faker->sentence,
        'birth_date' => $faker->date(),
        'gender' => $faker->sentence,
        'phone_verified' => $faker->boolean(),
        'email_verified' => $faker->boolean(),
        'address' => $faker->sentence,
        'city' => $faker->sentence,
        'state_id' => $faker->boolean(),
        'country_id' => $faker->boolean(),
        'postal_code' => $faker->sentence,
        'device_type' => $faker->sentence,
        'device_token' => $faker->sentence,
        'login_token' => $faker->sentence,
        'reset_pass_token' => $faker->sentence,
        'language' => $faker->boolean(),
        'currency' => $faker->boolean(),
        'wallet_balance' => $faker->randomFloat,
        'last_seen' => $faker->dateTime,
        'login_status' => $faker->boolean(),
        'status' => $faker->boolean(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'referral_code' => $faker->sentence,
        'invite_code' => $faker->sentence,
        'salt' => $faker->sentence,
        'otp' => $faker->sentence,
        'strip_id' => $faker->sentence,
        'delete_status' => $faker->randomNumber(5),
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Event::class, static function (Faker\Generator $faker) {
    return [
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Driver::class, static function (Faker\Generator $faker) {
    return [
        'first_name' => $faker->firstName,
        'last_name' => $faker->lastName,
        'password' => bcrypt($faker->password),
        'business_name' => $faker->sentence,
        'business_address' => $faker->sentence,
        'main_line_phone' => $faker->sentence,
        'business_tdlr' => $faker->sentence,
        'business_ein' => $faker->sentence,
        'agent_contact_info' => $faker->sentence,
        'hear_about_tug' => $faker->text(),
        'request_territory' => $faker->text(),
        'dispatch_system' => $faker->text(),
        'year_business' => $faker->sentence,
        'electronic_signature' => $faker->sentence,
        'social_id' => $faker->sentence,
        'social_type' => $faker->sentence,
        'avatar' => $faker->sentence,
        'email' => $faker->email,
        'country_code' => $faker->sentence,
        'phone_number' => $faker->sentence,
        'birth_date' => $faker->date(),
        'gender' => $faker->sentence,
        'driver_certificate' => $faker->sentence,
        'phone_verified' => $faker->boolean(),
        'email_verified' => $faker->boolean(),
        'service_ids' => $faker->text(),
        'availble_slots' => $faker->text(),
        'address' => $faker->sentence,
        'city' => $faker->sentence,
        'state_id' => $faker->boolean(),
        'country_id' => $faker->boolean(),
        'postal_code' => $faker->sentence,
        'device_type' => $faker->sentence,
        'device_token' => $faker->text(),
        'login_token' => $faker->sentence,
        'reset_pass_token' => $faker->sentence,
        'language' => $faker->boolean(),
        'service_description' => $faker->text(),
        'currency' => $faker->randomNumber(5),
        'wallet_balance' => $faker->randomFloat,
        'last_seen' => $faker->dateTime,
        'login_status' => $faker->randomNumber(5),
        'payment_email' => $faker->sentence,
        'account_holder_name' => $faker->sentence,
        'bank_name' => $faker->sentence,
        'bank_location' => $faker->sentence,
        'bank_code' => $faker->sentence,
        'bank_account_number' => $faker->sentence,
        'profile_description' => $faker->text(),
        'status' => $faker->boolean(),
        'check_all' => $faker->text(),
        'bank_state_id' => $faker->randomNumber(5),
        'approv_status' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'referral_code' => $faker->sentence,
        'invite_code' => $faker->sentence,
        'salt' => $faker->sentence,
        'otp' => $faker->sentence,
        'earn_cash' => $faker->randomFloat,
        'earnings' => $faker->randomFloat,
        'driver_paid' => $faker->randomFloat,
        'delete_status' => $faker->randomNumber(5),
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\ServiceCategory::class, static function (Faker\Generator $faker) {
    return [
        'service_category_id' => $faker->sentence,
        'category_name' => $faker->sentence,
        'category_name_french' => $faker->sentence,
        'category_name_spanish' => $faker->sentence,
        'category_name_swati' => $faker->sentence,
        'category_image' => $faker->sentence,
        'category_type' => $faker->boolean(),
        'level_type' => $faker->boolean(),
        'level_amount' => $faker->randomFloat,
        'priority' => $faker->randomNumber(5),
        'status' => $faker->boolean(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\DriverDocument::class, static function (Faker\Generator $faker) {
    return [
        'document_name' => $faker->sentence,
        'status' => $faker->boolean(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\DriverProof::class, static function (Faker\Generator $faker) {
    return [
        'driver_id' => $faker->randomNumber(5),
        'document_id' => $faker->randomNumber(5),
        'expiry_date' => $faker->dateTime,
        'status' => $faker->boolean(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Promocode::class, static function (Faker\Generator $faker) {
    return [
        'coupon_code' => $faker->sentence,
        'description' => $faker->text(),
        'discount' => $faker->randomNumber(5),
        'discount_type' => $faker->boolean(),
        'validity' => $faker->boolean(),
        'activation_date' => $faker->date(),
        'expiry_date' => $faker->date(),
        'usage_limit' => $faker->randomNumber(5),
        'status' => $faker->boolean(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Service::class, static function (Faker\Generator $faker) {
    return [
        'category_id' => $faker->sentence,
        'service_name' => $faker->sentence,
        'service_name_french' => $faker->sentence,
        'service_name_spanish' => $faker->sentence,
        'service_name_swati' => $faker->sentence,
        'service_image' => $faker->sentence,
        'fixed_fare' => $faker->randomFloat,
        'base_fare' => $faker->randomFloat,
        'visit_fare' => $faker->randomFloat,
        'price_per_hour' => $faker->randomFloat,
        'price_per_km' => $faker->randomFloat,
        'price_per_min' => $faker->randomFloat,
        'user_cancellation_charge' => $faker->randomFloat,
        'user_cancellation_time' => $faker->randomNumber(5),
        'admin_commission' => $faker->randomFloat,
        'surge_price' => $faker->randomNumber(5),
        'start_time' => $faker->sentence,
        'end_time' => $faker->sentence,
        'surge_type' => $faker->sentence,
        'surge_value' => $faker->randomNumber(5),
        'amount_type' => $faker->boolean(),
        'night_surcharge' => $faker->randomFloat,
        'night_surcharge_start' => $faker->time(),
        'night_surcharge_stop' => $faker->time(),
        'night_surchare_rate' => $faker->randomFloat,
        'peektime_surcharge' => $faker->boolean(),
        'monday_start_time' => $faker->time(),
        'monday_stop_time' => $faker->time(),
        'monday_surcharge' => $faker->randomFloat,
        'tuesday_start_time' => $faker->time(),
        'tuesday_stop_time' => $faker->time(),
        'tuesday_surcharge' => $faker->randomFloat,
        'wednesday_start_time' => $faker->time(),
        'wednesday_stop_time' => $faker->time(),
        'wednesday_surcharge' => $faker->randomFloat,
        'thursday_start_time' => $faker->time(),
        'thursday_stop_time' => $faker->time(),
        'thursday_surcharge' => $faker->randomFloat,
        'friday_start_time' => $faker->time(),
        'friday_stop_time' => $faker->time(),
        'friday_surcharge' => $faker->randomFloat,
        'saturday_start_time' => $faker->time(),
        'saturday_stop_time' => $faker->time(),
        'saturday_surcharge' => $faker->randomFloat,
        'sunday_start_time' => $faker->time(),
        'sunday_stop_time' => $faker->time(),
        'sunday_surcharge' => $faker->randomFloat,
        'status' => $faker->boolean(),
        'has_level' => $faker->randomNumber(5),
        'Level_entry' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\BankDetail::class, static function (Faker\Generator $faker) {
    return [
        'account_holder_name' => $faker->sentence,
        'bank_name' => $faker->sentence,
        'bank_location' => $faker->sentence,
        'bank_code' => $faker->sentence,
        'bank_account_number' => $faker->sentence,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Banner::class, static function (Faker\Generator $faker) {
    return [
        'category_id' => $faker->randomNumber(5),
        'title' => $faker->sentence,
        'description' => $faker->text(),
        'status' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Transaction::class, static function (Faker\Generator $faker) {
    return [
        'transaction_token' => $faker->sentence,
        'customer_id' => $faker->randomNumber(5),
        'driver_id' => $faker->randomNumber(5),
        'transaction_type' => $faker->sentence,
        'transaction_date' => $faker->dateTime,
        'transaction_amount' => $faker->randomFloat,
        'transaction_mode' => $faker->sentence,
        'card_number' => $faker->sentence,
        'transaction_notes' => $faker->text(),
        'transaction_notes_ar' => $faker->text(),
        'strip_response' => $faker->text(),
        'transaction_status' => $faker->boolean(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\BannerCategory::class, static function (Faker\Generator $faker) {
    return [
        'category_name' => $faker->sentence,
        'status' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\VehicleCategory::class, static function (Faker\Generator $faker) {
    return [
        'category_name' => $faker->sentence,
        'status' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Vehicle::class, static function (Faker\Generator $faker) {
    return [
        'category_id' => $faker->randomNumber(5),
        'name' => $faker->firstName,
        'transport_capacity' => $faker->sentence,
        'towing_capacity' => $faker->sentence,
        'status' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\DriverFeedback::class, static function (Faker\Generator $faker) {
    return [
        'from_id' => $faker->randomNumber(5),
        'to_id' => $faker->randomNumber(5),
        'job_id' => $faker->randomNumber(5),
        'rating' => $faker->randomFloat,
        'feedback' => $faker->sentence,
        'status' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\CustomerFeedback::class, static function (Faker\Generator $faker) {
    return [
        'from_id' => $faker->randomNumber(5),
        'to_id' => $faker->randomNumber(5),
        'job_id' => $faker->randomNumber(5),
        'rating' => $faker->randomFloat,
        'feedback' => $faker->sentence,
        'status' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Job::class, static function (Faker\Generator $faker) {
    return [
        'job_number' => $faker->sentence,
        'job_date' => $faker->date(),
        'surge_status' => $faker->randomNumber(5),
        'surge_value' => $faker->randomFloat,
        'surge_type' => $faker->sentence,
        'customer_id' => $faker->randomNumber(5),
        'service_id' => $faker->randomNumber(5),
        'customer_location' => $faker->sentence,
        'customer_lat' => $faker->sentence,
        'customer_lon' => $faker->sentence,
        'category_id' => $faker->randomNumber(5),
        'paid_id' => $faker->sentence,
        'paid_status' => $faker->randomNumber(5),
        'request_status' => $faker->sentence,
        'request_type' => $faker->randomNumber(5),
        'contact_name' => $faker->sentence,
        'contact_email' => $faker->sentence,
        'contact_phone_number' => $faker->sentence,
        'est_amount' => $faker->sentence,
        'est_distance' => $faker->sentence,
        'est_duration' => $faker->sentence,
        'est_amount_driver' => $faker->sentence,
        'car_brand' => $faker->sentence,
        'car_damage' => $faker->sentence,
        'comments_notes' => $faker->sentence,
        'location_details' => $faker->sentence,
        'vehicle_id' => $faker->randomNumber(5),
        'location_type' => $faker->sentence,
        'drop_lat' => $faker->randomFloat,
        'drop_lon' => $faker->randomFloat,
        'drop_location' => $faker->text(),
        'request_date' => $faker->sentence,
        'request_time' => $faker->sentence,
        'accept_time' => $faker->sentence,
        'start_time' => $faker->sentence,
        'reach_time' => $faker->sentence,
        'service_start_time' => $faker->sentence,
        'service_end_time' => $faker->sentence,
        'service_status' => $faker->randomNumber(5),
        'cancel_service_status' => $faker->randomNumber(5),
        'driver_id' => $faker->randomNumber(5),
        'total_distance' => $faker->randomFloat,
        'total_amount' => $faker->randomFloat,
        'unit_price' => $faker->randomNumber(5),
        'level_type' => $faker->randomNumber(5),
        'main_level_amount' => $faker->randomFloat,
        'sub_level_amount' => $faker->randomFloat,
        'visit_fare' => $faker->randomFloat,
        'price_per_km' => $faker->randomNumber(5),
        'site_commission' => $faker->randomFloat,
        'extra_charge' => $faker->randomFloat,
        'misc_charge' => $faker->randomFloat,
        'driver_discount' => $faker->randomFloat,
        'distance_rate' => $faker->randomFloat,
        'cancel_reason' => $faker->text(),
        'current_satus' => $faker->randomNumber(5),
        'cancel_job_satus' => $faker->randomNumber(5),
        'payment_satus' => $faker->randomNumber(5),
        'currency' => $faker->sentence,
        'card_number' => $faker->sentence,
        'payment_type' => $faker->sentence,
        'balance_amount' => $faker->randomFloat,
        'strip_name' => $faker->sentence,
        'strip_id' => $faker->sentence,
        'stripe_token' => $faker->text(),
        'language' => $faker->sentence,
        'provider_ids' => $faker->sentence,
        'sub_service' => $faker->sentence,
        'sub_service_ar' => $faker->sentence,
        'bank_state_id' => $faker->sentence,
        'status' => $faker->randomNumber(5),
        'customer_signature' => $faker->text(),
        'coupon_id' => $faker->randomNumber(5),
        'promo_discount' => $faker->randomFloat,
        'admin_cash' => $faker->randomNumber(5),
        'special_instruction' => $faker->text(),
        'cancellation_amount' => $faker->randomFloat,
        'cancellation_percentage' => $faker->randomFloat,
        'refund_status' => $faker->randomNumber(5),
        'additional_amount' => $faker->randomFloat,
        'mark_paid' => $faker->boolean(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Vendor::class, static function (Faker\Generator $faker) {
    return [
        'name' => $faker->firstName,
        'email' => $faker->email,
        'number' => $faker->sentence,
        'address' => $faker->text(),
        'status' => $faker->boolean(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Page::class, static function (Faker\Generator $faker) {
    return [
        'page_name' => $faker->sentence,
        'page_title' => $faker->sentence,
        'description' => $faker->text(),
        'status' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\EmergencyContact::class, static function (Faker\Generator $faker) {
    return [
        'customer_id' => $faker->randomNumber(5),
        'driver_id' => $faker->randomNumber(5),
        'contact_name' => $faker->sentence,
        'phone_number' => $faker->sentence,
        'status' => $faker->boolean(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Assistant::class, static function (Faker\Generator $faker) {
    return [
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Assistant::class, static function (Faker\Generator $faker) {
    return [
        'first_name' => $faker->firstName,
        'middle_name' => $faker->sentence,
        'last_name' => $faker->lastName,
        'ssn' => $faker->sentence,
        'dob' => $faker->date(),
        'age' => $faker->randomNumber(5),
        'assistant_pin' => $faker->sentence,
        'driver_license_number' => $faker->sentence,
        'home_address' => $faker->sentence,
        'payroll_number' => $faker->sentence,
        'phone_number' => $faker->sentence,
        'email' => $faker->email,
        'contract_start_date' => $faker->date(),
        'contract_end_date' => $faker->date(),
        'salary_type' => $faker->boolean(),
        'salary' => $faker->randomNumber(5),
        'services_provided' => $faker->sentence,
        'schedule' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\AssistantCertificate::class, static function (Faker\Generator $faker) {
    return [
        'assistant_id' => $faker->sentence,
        'name' => $faker->firstName,
        'issue_date' => $faker->date(),
        'expiry_date' => $faker->date(),
        'deleted_at' => null,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\AssistantFeedback::class, static function (Faker\Generator $faker) {
    return [
        'from_id' => $faker->randomNumber(5),
        'to_id' => $faker->randomNumber(5),
        'job_id' => $faker->randomNumber(5),
        'rating' => $faker->randomFloat,
        'feedback' => $faker->sentence,
        'status' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'deleted_at' => null,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\VendorPricing::class, static function (Faker\Generator $faker) {
    return [
        'service_id' => $faker->randomNumber(5),
        'price' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'deleted_at' => null,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Provider::class, static function (Faker\Generator $faker) {
    return [
        'name' => $faker->firstName,
        'email' => $faker->email,
        'phone' => $faker->sentence,
        'vendor_id' => $faker->sentence,
        'vehicle_id' => $faker->randomNumber(5),
        'driver_id' => $faker->randomNumber(5),
        'assistant_id' => $faker->sentence,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Route::class, static function (Faker\Generator $faker) {
    return [
        'driver_id' => $faker->randomNumber(5),
        'assistant_id' => $faker->sentence,
        'pickup_address' => $faker->sentence,
        'pickup_latitude' => $faker->sentence,
        'pickup_longitude' => $faker->sentence,
        'drop_address' => $faker->sentence,
        'drop_latitude' => $faker->sentence,
        'drop_longitude' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'deleted_at' => null,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Role::class, static function (Faker\Generator $faker) {
    return [
        'name' => $faker->firstName,
        'guard_name' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Permission::class, static function (Faker\Generator $faker) {
    return [
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Permission::class, static function (Faker\Generator $faker) {
    return [
        'name' => $faker->firstName,
        'guard_name' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\SpecialAssistance::class, static function (Faker\Generator $faker) {
    return [
        'name' => $faker->firstName,
        'status' => $faker->boolean(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'deleted_at' => null,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\DriverAvailbility::class, static function (Faker\Generator $faker) {
    return [
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\DriverAvailiblity::class, static function (Faker\Generator $faker) {
    return [
        'driver_id' => $faker->randomNumber(5),
        'days' => $faker->randomNumber(5),
        'start_time' => $faker->time(),
        'end_time' => $faker->time(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'deleted_at' => null,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\City::class, static function (Faker\Generator $faker) {
    return [
        'name' => $faker->firstName,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'deleted_at' => null,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\CityPricing::class, static function (Faker\Generator $faker) {
    return [
        'city_id' => $faker->randomNumber(5),
        'service_id' => $faker->randomNumber(5),
        'price' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'deleted_at' => null,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\AssistantAvailbility::class, static function (Faker\Generator $faker) {
    return [
        'assistant_id' => $faker->sentence,
        'days' => $faker->randomNumber(5),
        'start_time' => $faker->time(),
        'end_time' => $faker->time(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'deleted_at' => null,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\JobLocation::class, static function (Faker\Generator $faker) {
    return [
        'job_id' => $faker->sentence,
        'pickup_address' => $faker->sentence,
        'drop_address' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'deleted_at' => null,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\DriverLocation::class, static function (Faker\Generator $faker) {
    return [
        'name' => $faker->firstName,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Dashboard::class, static function (Faker\Generator $faker) {
    return [
        'name' => $faker->firstName,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\VendorServicePrice::class, static function (Faker\Generator $faker) {
    return [
        'vendor_id' => $faker->sentence,
        'special_assistant_id' => $faker->randomNumber(5),
        'city_id' => $faker->randomNumber(5),
        'service_id' => $faker->randomNumber(5),
        'price_type' => $faker->sentence,
        'price' => $faker->randomNumber(5),
        'from' => $faker->randomNumber(5),
        'to' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'deleted_at' => null,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Company::class, static function (Faker\Generator $faker) {
    return [
        'vendor_id' => $faker->sentence,
        'provider_id' => $faker->randomNumber(5),
        'address_for_the_business' => $faker->sentence,
        'address_line_2' => $faker->sentence,
        'phone_number' => $faker->sentence,
        'vendor_account_manager' => $faker->sentence,
        'email_address' => $faker->sentence,
        'fax_number' => $faker->sentence,
        'state_of_operation' => $faker->sentence,
        'provider_type' => $faker->sentence,
        'provider_status' => $faker->sentence,
        'RSD_solution' => $faker->sentence,
        'api_trip_integration' => $faker->sentence,
        'business_type' => $faker->sentence,
        'minority_owned' => $faker->boolean(),
        'woman_owned' => $faker->boolean(),
        'disadvantage_owned' => $faker->boolean(),
        'veteran_owned' => $faker->boolean(),
        'phone_numbers' => $faker->randomNumber(5),
        'email' => $faker->email,
        'npi_number' => $faker->sentence,
        'medicaid_number' => $faker->sentence,
        'tax_id' => $faker->sentence,
        'status' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Profile::class, static function (Faker\Generator $faker) {
    return [
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Profile::class, static function (Faker\Generator $faker) {
    return [
        'provider_name' => $faker->sentence,
        'primary_phone_number' => $faker->randomNumber(5),
        'secondary_phone_number' => $faker->randomNumber(5),
        'primary_voice_number' => $faker->randomNumber(5),
        'secondary_voice_number' => $faker->randomNumber(5),
        'primary_email_address' => $faker->sentence,
        'secondary_email_address' => $faker->sentence,
        'fax_number' => $faker->randomNumber(5),
        'medicaid_id' => $faker->sentence,
        'tax_id' => $faker->sentence,
        'npi_number' => $faker->sentence,
        'description' => $faker->text(),
        'logo' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        'business_type' => ['en' => $faker->sentence],
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\ProfileSetting::class, static function (Faker\Generator $faker) {
    return [
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\ProfileSetting::class, static function (Faker\Generator $faker) {
    return [
        'provider_id' => $faker->randomNumber(5),
        'provider_name' => $faker->sentence,
        'primary_phone_number' => $faker->randomNumber(5),
        'secondary_phone_number' => $faker->randomNumber(5),
        'primary_voice_number' => $faker->randomNumber(5),
        'secondary_voice_number' => $faker->randomNumber(5),
        'primary_email_address' => $faker->sentence,
        'secondary_email_address' => $faker->sentence,
        'fax_number' => $faker->randomNumber(5),
        'medicaid_id' => $faker->sentence,
        'tax_id' => $faker->sentence,
        'npi_number' => $faker->sentence,
        'description' => $faker->text(),
        'logo' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        'business_type' => ['en' => $faker->sentence],
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\WorkingHour::class, static function (Faker\Generator $faker) {
    return [
        'provider_id' => $faker->randomNumber(5),
        'vendor_id' => $faker->sentence,
        'day' => $faker->sentence,
        'start_time' => $faker->sentence,
        'end_time' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\LocationSetting::class, static function (Faker\Generator $faker) {
    return [
        'provider_id' => $faker->randomNumber(5),
        'address' => $faker->text(),
        'buliding_name' => $faker->sentence,
        'city' => $faker->sentence,
        'state' => $faker->sentence,
        'country' => $faker->sentence,
        'postal_code' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
    ];
});

$factory->define(App\Models\DailyAttendance::class, static function (Faker\Generator $faker) {
    return [        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\InspectionForm::class, static function (Faker\Generator $faker) {
    return [
        'service_id' => $faker->randomNumber(5),
        'questions' => $faker->sentence,
        'questions_type' => $faker->sentence,
        'status' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});


$factory->define(App\Models\DailyAttendance::class, static function (Faker\Generator $faker) {
    return [
        
        
    ];
});

/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\PunchReport::class, static function (Faker\Generator $faker) {
    return [
        'driver_id' => $faker->randomNumber(5),
        'punch_in' => $faker->dateTime,
        'punch_out' => $faker->dateTime,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,  
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\GeoLocation::class, static function (Faker\Generator $faker) {
    return [
        'driver_id' => $faker->randomNumber(5),
        'location_name' => $faker->sentence,
        'geo_fence' => $faker->randomNumber(5),
        'latitude' => $faker->randomNumber(5),
        'longitude' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\CancellationPolicy::class, static function (Faker\Generator $faker) {
    return [
        'provider_id' => $faker->randomNumber(5),
        'job_id' => $faker->sentence,
        'type' => $faker->sentence,
        'hours' => $faker->randomNumber(5),
        'minutes' => $faker->randomNumber(5),
        'percentage_fee' => $faker->sentence,
        'fixed_fee' => $faker->sentence,
        'cancelled_by' => $faker->randomNumber(5),
        'cancelled_by_id' => $faker->randomNumber(5),
        'notes' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\VendorSetPricing::class, static function (Faker\Generator $faker) {
    return [
        'provider_id' => $faker->randomNumber(5),
        'created_by' => $faker->randomNumber(5),
        'city' => $faker->sentence,
        'service_id' => $faker->randomNumber(5),
        'price_type' => $faker->sentence,
        'from' => $faker->sentence,
        'to' => $faker->sentence,
        'price' => $faker->sentence,
        'base_price' => $faker->sentence,
        'visit_price' => $faker->sentence,
        'price_per_mile' => $faker->sentence,
        'fixed_price' => $faker->sentence,
        'status' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\UserDocumentUpload::class, static function (Faker\Generator $faker) {
    return [
        'document_name' => $faker->sentence,
        'role' => $faker->sentence,
        'admin_id' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\VehicleProof::class, static function (Faker\Generator $faker) {
    return [
        'driver_id' => $faker->randomNumber(5),
        'document_id' => $faker->randomNumber(5),
        'expiry_date' => $faker->dateTime,
        'created_by' => $faker->randomNumber(5),
        'issue_date' => $faker->date(),
        'status' => $faker->boolean(),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\OverallPricing::class, static function (Faker\Generator $faker) {
    return [
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\Driver::class, static function (Faker\Generator $faker) {
    return [
        'employee_type' => $faker->sentence,
        'first_name' => $faker->firstName,
        'last_name' => $faker->lastName,
        'password' => bcrypt($faker->password),
        'vendor_approve_id' => $faker->sentence,
        'vendor_reject_id' => $faker->sentence,
        'business_name' => $faker->sentence,
        'business_address' => $faker->sentence,
        'main_line_phone' => $faker->sentence,
        'business_tdlr' => $faker->sentence,
        'business_ein' => $faker->sentence,
        'agent_contact_info' => $faker->sentence,
        'hear_about_tug' => $faker->text(),
        'request_territory' => $faker->text(),
        'dispatch_system' => $faker->text(),
        'year_business' => $faker->sentence,
        'electronic_signature' => $faker->sentence,
        'social_id' => $faker->sentence,
        'social_type' => $faker->sentence,
        'email' => $faker->email,
        'country_code' => $faker->sentence,
        'phone_number' => $faker->sentence,
        'birth_date' => $faker->date(),
        'gender' => $faker->sentence,
        'driver_certificate' => $faker->sentence,
        'phone_verified' => $faker->boolean(),
        'email_verified' => $faker->boolean(),
        'service_ids' => $faker->text(),
        'expired_services' => $faker->text(),
        'availble_slots' => $faker->text(),
        'address' => $faker->sentence,
        'city' => $faker->sentence,
        'state_id' => $faker->boolean(),
        'country_id' => $faker->boolean(),
        'postal_code' => $faker->sentence,
        'device_type' => $faker->sentence,
        'device_token' => $faker->text(),
        'login_token' => $faker->sentence,
        'reset_pass_token' => $faker->sentence,
        'language' => $faker->boolean(),
        'service_description' => $faker->text(),
        'currency' => $faker->randomNumber(5),
        'wallet_balance' => $faker->randomFloat,
        'last_seen' => $faker->dateTime,
        'login_status' => $faker->randomNumber(5),
        'payment_email' => $faker->sentence,
        'account_holder_name' => $faker->sentence,
        'bank_name' => $faker->sentence,
        'bank_location' => $faker->sentence,
        'bank_code' => $faker->sentence,
        'bank_account_number' => $faker->sentence,
        'profile_description' => $faker->text(),
        'status' => $faker->boolean(),
        'general_status' => $faker->boolean(),
        'check_all' => $faker->text(),
        'bank_state_id' => $faker->randomNumber(5),
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        'referral_code' => $faker->sentence,
        'invite_code' => $faker->sentence,
        'salt' => $faker->sentence,
        'otp' => $faker->sentence,
        'earnings' => $faker->randomFloat,
        'middle_name' => $faker->sentence,
        'ssn' => $faker->sentence,
        'age' => $faker->randomNumber(5),
        'driver_pin' => $faker->sentence,
        'license_number' => $faker->sentence,
        'expiry_date' => $faker->date(),
        'payroll_number' => $faker->sentence,
        'contract_start_date' => $faker->date(),
        'contract_end_date' => $faker->date(),
        'working_hours' => $faker->randomNumber(5),
        'salary' => $faker->sentence,
        'service_id' => $faker->randomNumber(5),
        'is_service_kids' => $faker->boolean(),
        'deleted_at' => null,
        'salary_type' => $faker->sentence,
        'special_assistant_id' => $faker->randomNumber(5),
        'provider_id' => $faker->randomNumber(5),
        'created_by' => $faker->randomNumber(5),
        'role_id' => $faker->sentence,
        'fcm_token' => $faker->sentence,
        'token' => $faker->text(),
        'is_driver_online' => $faker->boolean(),
        'latitude' => $faker->randomFloat,
        'longitude' => $faker->randomFloat,
        'is_on_special_assistance' => $faker->boolean(),
        'is_created_from' => $faker->sentence,
        'special_assistant_ids' => $faker->sentence,
        'is_archive' => $faker->boolean(),
        'excluded_driver_id' => $faker->sentence,
        'geo_location_id' => $faker->sentence,
        'assistant_pin' => $faker->sentence,
        'driver_wallet' => $faker->randomNumber(5),
        'is_job_applicant' => $faker->boolean(),
        'avatar' => $faker->sentence,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\VehicleLocation::class, static function (Faker\Generator $faker) {
    return [
        'vehicle_id' => $faker->randomNumber(5),
        'latitude' => $faker->sentence,
        'longitude' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
/** @var \Illuminate\Database\Eloquent\Factory $factory */
$factory->define(App\Models\PluggableJob::class, static function (Faker\Generator $faker) {
    return [
        'customer_id' => $faker->sentence,
        'pick_up_address' => $faker->sentence,
        'drop_address' => $faker->sentence,
        'notes' => $faker->sentence,
        'created_at' => $faker->dateTime,
        'updated_at' => $faker->dateTime,
        
        
    ];
});
