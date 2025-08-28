<?php

namespace App\Http\Requests\Admin\Driver;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateDriver extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.driver.edit', $this->driver);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $adminId = auth()->guard('admin')->user()->id;

        $driverId = $this->driver ? $this->driver->id : null;

        return [
            'employee_type' => ['nullable', 'string'],
            'prefer_type' => ['nullable'],
            'first_name' => ['required', 'regex:/^[a-zA-Z\s]+$/'],
            // 'last_name' => ['required', 'regex:/^[a-zA-Z\s]+$/'],
            'last_name' => [
                function ($attribute, $value, $fail) {
                    $employeeType = request()->input('employee_type');
                    if (in_array($employeeType, [0, 1]) && empty($value)) {
                        $fail('The last name field is required.');
                    }
                }
            ],
            'ssn' => [
                'nullable',
                'regex:/^\d{3}-\d{2}-\d{4}$/',
                Rule::unique('drivers', 'ssn')->ignore($this->driver->id),
                function ($attribute, $value, $fail) {
                    $employeeType = request()->input('employee_type');
                    if (in_array($employeeType, [0, 1]) && empty($value)) {
                        $fail('The SSN field is required for employee type 0 and 1.');
                    }
                },
            ],

            'last_name' => ['nullable', 'regex:/^[a-zA-Z\s]+$/'], // Separate regex validation
            'middle_name' => ['nullable', 'regex:/^[a-zA-Z\s]+$/'],
            // 'password' => ['nullable', 'min:8', 'max:8',  'regex:/^.*(?=.{3,})(?=.*[a-zA-Z])(?=.*[0-9]).*$/', 'string'],
            'business_name' => ['nullable', 'string'],
            'business_address' => ['nullable', 'string'],
            'main_line_phone' => ['nullable', 'string'],
            'business_tdlr' => ['nullable', 'string'],
            'gender' => ['nullable'],
            'business_ein' => ['nullable', 'string'],
            'agent_contact_info' => ['nullable', 'string'],
            'hear_about_tug' => ['nullable', 'string'],
            'request_territory' => ['nullable', 'string'],
            'dispatch_system' => ['nullable', 'string'],
            'year_business' => ['nullable', 'string'],
            'electronic_signature' => ['nullable', 'string'],
            'social_id' => ['nullable', 'string'],
            'social_type' => ['nullable', 'string'],
            'email' => ['nullable', 'string', Rule::unique('drivers')->where(function ($query) use ($adminId) {
                return $query->where('id', '!=', $this->driver->id)
                    ->whereIn('employee_type', [0, 1]);
            })],
            // 'email' => ['sometimes', 'email', Rule::unique('drivers')],
            'country_code' => ['required', 'string'],
            'phone_number' => ['required', 'numeric', Rule::unique('drivers')->where(function ($query) use ($adminId, $driverId) {
                return $query->where('id', '!=',  $driverId);
            })],
            'birth_date' => [
                'nullable',
                'date',
                function ($attribute, $value, $fail) {
                    if ($value) {
                        $birthDate = new \DateTime($value);
                        $today = new \DateTime();
                        $age = $today->diff($birthDate)->y;

                        if ($age < 18) {
                            $fail('The driver must be at least 18 years old.');
                        }
                    }
                },
            ],
            'gender' => ['nullable', 'string'],
            'driver_certificate' => ['nullable', 'string'],
            'phone_verified' => ['nullable', 'boolean'],
            'email_verified' => ['nullable', 'boolean'],
            'service_ids' => ['nullable'],
            'availble_slots' => ['nullable', 'string'],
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
            'service_description' => ['nullable', 'string'],
            'currency' => ['nullable', 'integer'],
            'wallet_balance' => ['nullable', 'numeric'],
            'last_seen' => ['nullable', 'date'],
            'login_status' => ['nullable', 'integer'],
            'payment_email' => ['nullable', 'string'],
            'account_holder_name' => ['nullable', 'string'],
            'bank_name' => ['nullable', 'string'],
            'bank_location' => ['nullable', 'string'],
            'bank_code' => ['nullable', 'string'],
            'bank_account_number' => ['nullable', 'string'],
            'profile_description' => ['nullable', 'string'],
            'status' => ['nullable', 'boolean'],
            'check_all' => ['nullable', 'string'],
            'bank_state_id' => ['nullable', 'integer'],
            'approv_status' => ['nullable', 'integer'],
            'referral_code' => ['nullable', 'string'],
            'invite_code' => ['nullable', 'string'],
            'salt' => ['nullable', 'string'],
            'otp' => ['nullable', 'string'],
            'earn_cash' => ['nullable', 'numeric'],
            'driver_pin' => ['nullable', 'string'],
            'address' => ['nullable', 'string'],
            'expiry_date' => ['nullable', 'date'],
            'license_number' => ['nullable', 'string'],
            'payroll_number' => ['nullable'],
            'contract_start_date' => ['nullable', 'date'],
            'contract_end_date' => ['nullable', 'date', 'after:contract_start_date'],
            'salary_type' => ['nullable', 'boolean'],
            // 'salary' => ['required','numeric','gt:0',
            // function ($attribute, $value, $fail) {
            //         if ($value && $value < 1) {
            //             $fail('Please enter valid number only.');
            //         }
            //     }
            // ],
            'salary' => [
                function ($attribute, $value, $fail) {
                    $employeeType = request()->input('employee_type');
                    if (in_array($employeeType, [0, 1]) && empty($value)) {
                        $fail('The salary field is required.');
                    }
                }
            ],
            'salary' => ['nullable', 'numeric', 'gt:0', 'min:1'], // Allow null for Job Applicant (2)
            'is_service_kids' => ['nullable', 'boolean'],
            'working_hours' => ['nullable', 'integer'],
            //  'ssn' => ['nullable'],
            // 'ssn' => ['nullable', 'string',Rule::unique('drivers')->where(function ($query) use ($adminId) {
            //     return $query->where('created_by', $adminId)
            //                  ->where('id', '!=', $this->driver->id);
            // })],
            'age' => ['nullable', 'integer'],
            'special_assistant_id' => ['nullable'],
            'provider_id' => ['nullable'],
            'created_by' => ['nullable'],
            'role_id' => ['nullable'],
            'fcm_token' => ['nullable'],
            'is_driver_online' => ['nullable'],
            'latitude' => ['nullable'],
            'longitude' => ['nullable'],
            'is_on_special_assistance' => ['nullable'],
            'is_created_from' => ['nullable'],
            'special_assistant_ids' => ['nullable'],
            'geo_location_id' => ['nullable'],
            'is_job_applicant' => ['nullable'],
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

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'email.unique' => 'The email has already been taken for a driver created by you.',
            'contract_end_date.after' => 'The contract end date must be a date after or not equal to the contract start date.',
            'phone_number.unique' => 'The Phone Number has already been taken for a driver created by you.',
            'ssn.unique' => 'The SSN has already been taken for a driver created by you.',
            'payroll_number.required' => 'The Payroll Number should be required!',
            'payroll_number.integer' => 'The Payroll Number should be numeric!',
            'password.min' => 'The password must be at least 8 characters long.',
            'password.max' => 'The password cannot exceed 8 characters.',
            'first_name.regex' => 'The first name may only contain letters and spaces.',
            'last_name.regex' => 'The last name may only contain letters and spaces.',
            'phone_number.numeric' => 'The phone number must be a valid numeric value.',
            'salary.numeric' => 'Salary must be a valid number.',
            'salary.gt' => 'Salary must be greater than 0.',
            'country_code.required' => 'The country code field is required.',
            'middle_name.regex' => 'The middle name may only contain letters and spaces.',
            'ssn.required' => 'The SSN field is required.',
            'ssn.regex' => 'The SSN format must be XXX-XX-XXXX.',
        ];
    }
}
