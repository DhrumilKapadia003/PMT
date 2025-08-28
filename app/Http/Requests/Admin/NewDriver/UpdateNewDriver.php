<?php

namespace App\Http\Requests\Admin\NewDriver;

use Brackets\Translatable\TranslatableFormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateNewDriver extends TranslatableFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.new-driver.edit', $this->newDriver);
    }

/**
     * Get the validation rules that apply to the requests untranslatable fields.
     *
     * @return array
     */
    public function untranslatableRules(): array {
        return [
            'employee_type' => ['nullable', 'string'],
            'first_name' => ['nullable', 'string'],
            'last_name' => ['nullable', 'string'],
            'middle_name' => ['nullable', 'string'],
            'password' => ['nullable', 'confirmed', 'min:7', 'regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9]).*$/', 'string'],
            'business_name' => ['nullable', 'string'],
            'business_address' => ['nullable', 'string'],
            'main_line_phone' => ['nullable', 'string'],
            'business_tdlr' => ['nullable', 'string'],
            'business_ein' => ['nullable', 'string'],
            'agent_contact_info' => ['nullable', 'string'],
            'hear_about_tug' => ['nullable', 'string'],
            'request_territory' => ['nullable', 'string'],
            'dispatch_system' => ['nullable', 'string'],
            'year_business' => ['nullable', 'date'],
            'electronic_signature' => ['nullable', 'string'],
            'social_id' => ['nullable', 'string'],
            'social_type' => ['nullable', 'string'],
            'email' => ['nullable', 'email', Rule::unique('new_drivers', 'email')->ignore($this->newDriver->getKey(), $this->newDriver->getKeyName()), 'string'],
            'country_code' => ['nullable', 'string'],
            'phone_number' => ['nullable', 'string'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string'],
            'driver_certificate' => ['nullable', 'string'],
            'phone_verified' => ['sometimes', 'boolean'],
            'email_verified' => ['sometimes', 'boolean'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'state_id' => ['nullable', 'string'],
            'country_id' => ['nullable', 'string'],
            'postal_code' => ['nullable', 'string'],
            'device_type' => ['nullable', 'string'],
            'device_token' => ['nullable', 'string'],
            'login_token' => ['nullable', 'string'],
            'reset_pass_token' => ['nullable', 'string'],
            'language' => ['nullable', 'string'],
            'service_description' => ['nullable', 'string'],
            'currency' => ['nullable', 'string'],
            'wallet_balance' => ['sometimes', 'numeric'],
            'last_seen' => ['nullable', 'date'],
            'login_status' => ['sometimes', 'boolean'],
            'payment_email' => ['nullable', 'string'],
            'account_holder_name' => ['nullable', 'string'],
            'bank_name' => ['nullable', 'string'],
            'bank_location' => ['nullable', 'string'],
            'bank_code' => ['nullable', 'string'],
            'bank_account_number' => ['nullable', 'string'],
            'profile_description' => ['nullable', 'string'],
            'status' => ['nullable', 'string'],
            'check_all' => ['sometimes', 'boolean'],
            'bank_state_id' => ['nullable', 'string'],
            'referral_code' => ['nullable', 'string'],
            'invite_code' => ['nullable', 'string'],
            'salt' => ['nullable', 'string'],
            'otp' => ['nullable', 'string'],
            'ssn' => ['nullable', 'string'],
            'age' => ['nullable', 'integer'],
            'driver_pin' => ['nullable', 'string'],
            'license_number' => ['nullable', 'string'],
            'expiry_date' => ['nullable', 'date'],
            'payroll_number' => ['nullable', 'string'],
            'contract_start_date' => ['nullable', 'date'],
            'contract_end_date' => ['nullable', 'date'],
            'working_hours' => ['nullable', 'string'],
            'salary' => ['nullable', 'numeric'],
            'service_id' => ['nullable', 'string'],
            'is_service_kids' => ['sometimes', 'boolean'],
            'salary_type' => ['nullable', 'string'],
            'special_assistant_id' => ['nullable', 'string'],
            'provider_id' => ['nullable', 'string'],
            'created_by' => ['nullable', 'string'],
            'role_id' => ['nullable', 'string'],
            'fcm_token' => ['nullable', 'string'],
            'token' => ['nullable', 'string'],
            'is_driver_online' => ['sometimes', 'boolean'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'is_on_special_assistance' => ['sometimes', 'boolean'],
            'is_created_from' => ['nullable', 'string'],
            'geo_location_id' => ['nullable', 'string'],
            'assistant_pin' => ['nullable', 'string'],
            'is_job_applicant' => ['sometimes', 'boolean'],
            

        ];
    }

    /**
     * Get the validation rules that apply to the requests translatable fields.
     *
     * @return array
     */
    public function translatableRules($locale): array {
        return [
            'service_ids' => ['nullable', 'string'],
            'availble_slots' => ['nullable', 'string'],
            'special_assistant_ids' => ['nullable', 'string'],
            
        ];
    }

    /**
     * Modify input data
     *
     * @return array
     */
    public function getSanitized(): array
    {
        $sanitized = $this->validated();


        //Add your code for manipulation with request data here

        return $sanitized;
    }
}
