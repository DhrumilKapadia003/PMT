<?php

namespace App\Http\Requests\Admin\Assistant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreAssistant extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.assistant.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string'],
            'middle_name' => ['nullable', 'string'],
            'last_name' => ['required', 'string'],
            'ssn' => ['nullable'],
            // 'ssn' => ['nullable', Rule::unique('assistant', 'ssn'), 'string'],
            'dob' => ['required', 'date'],
            'age' => ['nullable', 'integer'],
            'assistant_pin' => ['required', Rule::unique('assistant', 'assistant_pin'), 'string'],
            'driver_license_number' => ['nullable', 'string'],
            'home_address' => ['nullable', 'string'],
            'payroll_number' => ['required', Rule::unique('assistant', 'payroll_number'), 'string'],
            'phone_number' => ['required', Rule::unique('assistant', 'phone_number'), 'string'],
            'email' => ['required', 'email', Rule::unique('assistant', 'email'), 'string'],
            'contract_start_date' => ['nullable', 'date'],
            'contract_end_date' => ['nullable', 'date'],
            'salary_type' => ['required', 'boolean'],
            'salary' => ['required', 'numeric'],
            'services_provided' => ['nullable','array'],
            'schedule' => ['nullable', 'string'],
            'special_assistant_id'=>['nullable','array'],
            'special_assistant_ids'=>['nullable'],
            'created_by'=>['nullable'],
            'password'=>['nullable'],
            'role_id'=>['nullable'],
            'country_code'=>['nullable'],
            'fcm_token'=>['nullable'],
            'is_on_special_assistance'=>['nullable'],
            'account_holder_name'=>['nullable'],
            'bank_name'=>['nullable'],
            'bank_code'=>['nullable'],
            'bank_account_number'=>['nullable'],
            'longitude'=>['nullable'],
            'latitude'=>['nullable'],
            'is_assistant_online'=>['nullable'],
            'bank_location'=>['nullable']
        ];
    }


    // public function messages()
    // {
    //     return [
    //         'assistant_document.required' => 'The assistant document field is required.',
    //         'assistant_document.mimes' => 'The assistant document must be a PDF file.',
    //     ];
    // }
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

    public function messages()
    {
        return [
            'first_name.required' => 'The first name field is required.',
            'middle_name.required' => 'The middle name field is required.',
            'last_name.required' => 'The last name field is required.',
            'ssn.required' => 'The SSN field is required.',
            'ssn.unique' => 'The SSN has already been taken.',
            'dob.required' => 'The date of birth field is required.',
            'dob.date' => 'The date of birth must be a valid date.',
            'assistant_pin.required' => 'The assistant PIN field is required.',
            'assistant_pin.unique' => 'The assistant PIN has already been taken.',
            'payroll_number.required' => 'The payroll number field is required.',
            'payroll_number.unique' => 'The payroll number has already been taken.',
            'phone_number.required' => 'The phone number field is required.',
            'phone_number.unique' => 'The phone number has already been taken.',
            'email.required' => 'The email field is required.',
            'email.email' => 'The email must be a valid email address.',
            'email.unique' => 'The email has already been taken.',
            'contract_start_date.date' => 'The contract start date must be a valid date.',
            'contract_end_date.date' => 'The contract end date must be a valid date.',
            'salary_type.required' => 'The salary type field is required.',
            'salary.boolean' => 'The salary must be a numeric value.',
            'salary.required' => 'The salary field is required.',
            'services_provided' => 'The services provided must be an array.',
        ];
    }

}
