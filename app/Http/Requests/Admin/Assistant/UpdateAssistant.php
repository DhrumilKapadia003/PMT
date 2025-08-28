<?php

namespace App\Http\Requests\Admin\Assistant;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateAssistant extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.assistant.edit', $this->assistant);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'first_name' => ['sometimes', 'string'],
            'middle_name' => ['nullable', 'string'],
            'last_name' => ['nullable', 'string'],
            // 'ssn' => ['sometimes', Rule::unique('assistant', 'ssn')->ignore($this->assistant->getKey(), $this->assistant->getKeyName()), 'string'],
            'ssn' => ['nullable'],
            'dob' => ['sometimes', 'date'],
            'age' => ['nullable', 'integer'],
            'assistant_pin' => ['sometimes', Rule::unique('assistant', 'assistant_pin')->ignore($this->assistant->getKey(), $this->assistant->getKeyName()), 'string'],
            'driver_license_number' => ['nullable', 'string'],
            'home_address' => ['nullable', 'string'],
            'payroll_number' => ['sometimes', Rule::unique('assistant', 'payroll_number')->ignore($this->assistant->getKey(), $this->assistant->getKeyName()), 'string'],
            'phone_number' => ['sometimes', Rule::unique('assistant', 'phone_number')->ignore($this->assistant->getKey(), $this->assistant->getKeyName()), 'string'],
            'email' => ['sometimes', 'email', Rule::unique('assistant', 'email')->ignore($this->assistant->getKey(), $this->assistant->getKeyName()), 'string'],
            'contract_start_date' => ['nullable', 'date'],
            'contract_end_date' => ['nullable', 'date'],
            'salary_type' => ['sometimes', 'boolean'],
            'salary' => ['sometimes', 'numeric'],
            'services_provided' => ['nullable'],
            'schedule' => ['nullable', 'string'],
            // 'assistant_document' => ['nullable', 'file', 'mimes:pdf'] 
            'special_assistant_id'=>['nullable'],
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
}
