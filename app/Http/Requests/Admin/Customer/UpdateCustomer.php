<?php

namespace App\Http\Requests\Admin\Customer;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateCustomer extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.customer.edit', $this->customer);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'first_name' => ['sometimes', 'string', 'regex:/^[\p{L}\s]+$/u'],
            'last_name' => ['sometimes', 'string', 'regex:/^[\p{L}]+$/u'],
            //'password' => ['nullable', 'confimed', 'min:7', 'regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9]).*$/', 'string'],
            'social_id' => ['nullable', 'string'],
            'social_type' => ['nullable', 'string'],
            'avatar' => ['nullable', 'string'],
            'country_code' => ['required', 'string'],
            'phone_number' => ['sometimes', 'string'],
            'birth_date' => ['nullable', 'date'],
            'gender' => ['nullable', 'string'],
            'phone_verified' => ['nullable', 'boolean'],
            'weight' => ['nullable'],
            'email_verified' => ['nullable', 'boolean'],
            'address' => ['nullable', 'string'],
            'city' => ['nullable', 'string'],
            'state_id' => ['nullable', 'boolean'],
            'country_id' => ['nullable', 'boolean'],
            'postal_code' => ['nullable', 'string'],
            'device_type' => ['nullable', 'string'],
            'device_token' => ['nullable', 'string'],
            'login_token' => ['nullable', 'string'],
            'reset_pass_token' => ['nullable', 'string'],
            'language' => ['nullable', 'boolean'],
            'currency' => ['nullable', 'boolean'],
            'wallet_balance' => ['nullable', 'numeric'],
            'last_seen' => ['nullable', 'date'],
            'login_status' => ['nullable', 'boolean'],
            'status' => [
                'nullable',
                'boolean',
                function ($attribute, $value, $fail) {
                    if ($this->customer->is_archive == 1) {
                        $fail('Cannot change status for an archived customer.');
                    }
                }
            ],
            'referral_code' => ['nullable', 'string'],
            'invite_code' => ['nullable', 'string'],
            'salt' => ['nullable', 'string'],
            'otp' => ['nullable', 'string'],
            'strip_id' => ['nullable', 'string'],

            'special_assistant_id' => ['nullable'],
            'created_by' => ['nullable', 'integer'],
            'special_assistant_ids' => ['nullable'],
            'provider' => ['nullable'],
            'excluded_driver_id' => ['nullable'],
            'address_name' => ['nullable'],

            'dob' => ['nullable'],
            'insurance_plan' => ['nullable'],
            'notes' => ['nullable'],
            'ssn' => [
                'nullable',
                'regex:/^\d{3}-\d{2}-\d{4}$/',
                Rule::unique('customers', 'ssn')->ignore($this->customer->id)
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
            'first_name.regex' => 'The first name may only contain letters.',
            'last_name.regex' => 'The last name may only contain letters.',
            'phone_number.regex' => 'The phone number may only contain numeric values.',
            'country_code.required' => 'Please select a country code.',
            'ssn.unique' => 'The SSN has already been taken for a customer created by you.',
            'ssn.regex' => 'The SSN format must be XXX-XX-XXXX.',
        ];
    }
}
