<?php

namespace App\Http\Requests\Admin\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreCustomer extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.customer.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'regex:/^[\p{L}\s]+$/u'],
            'last_name' => ['required', 'string', 'regex:/^[\p{L}]+$/u'],
            //'password' => ['nullable', 'confirmed', 'min:7', 'regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9]).*$/', 'string'],
            'social_id' => ['nullable', 'string'],
            'social_type' => ['nullable', 'string'],
            'avatar' => ['nullable', 'string'],
            'country_code' => ['required', 'string'],
            'phone_number' => ['required', 'string', 'regex:/^[0-9]+$/'],
            'birth_date' => ['nullable', 'date'],
            'phone_verified' => ['required', 'boolean'],
            'email_verified' => ['required', 'boolean'],
            // 'address' => ['required', 'string'],
            // 'city' => ['required', 'string'],
            'state_id' => ['required', 'boolean'],
            'country_id' => ['required', 'boolean'],
            // 'postal_code' => ['required', 'string'],
            'device_type' => ['nullable', 'string'],
            'device_token' => ['nullable', 'string'],
            'login_token' => ['nullable', 'string'],
            'reset_pass_token' => ['nullable', 'string'],
            'language' => ['nullable', 'boolean'],
            'currency' => ['nullable', 'boolean'],
            'wallet_balance' => ['nullable', 'numeric'],
            'last_seen' => ['nullable', 'date'],
            'weight' => ['nullable'],
            'login_status' => ['nullable', 'boolean'],
            'status' => [
                'nullable',
                'boolean',
            ],
            'referral_code' => ['nullable', 'string'],
            'invite_code' => ['nullable', 'string'],
            'salt' => ['nullable', 'string'],
            'otp' => ['nullable', 'string'],
            'strip_id' => ['nullable', 'string'],
            // 'delete_status' => ['required', 'integer'],
            'special_assistant_id' => ['nullable'],
            'created_by' => ['nullable', 'integer'],
            'special_assistant_ids' => ['nullable'],
            'provider' => ['nullable'],
            'address_name' => ['nullable'],
            'gender' => ['required'],
            'dob' => ['nullable'],
            'insurance_plan' => ['nullable'],
            'notes' => ['nullable'],
            'ssn' => [
                'nullable',
                'regex:/^\d{3}-\d{2}-\d{4}$/',
                Rule::unique('customers', 'ssn'),
            ],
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

    public function messages(): array
    {
        return [
            'first_name.required' => 'The first name is required.',
            'first_name.regex' => 'The first name may only contain letters.',
            'last_name.required' => 'The last name is required.',
            'last_name.regex' => 'The last name may only contain letters.',
            'phone_number.required' => 'The phone number is required.',
            'phone_number.regex' => 'The phone number may only contain numeric values.',
            'country_code.required' => 'Please select a country code.',
            'ssn.unique' => 'The SSN has already been taken for a customer created by you.',
            'ssn.regex' => 'The SSN format must be XXX-XX-XXXX.',
            'gender.required' => 'Gender is Required',
            // Custom messages for other fields can be added here
        ];
    }
}
