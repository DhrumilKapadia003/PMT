<?php

namespace App\Http\Requests\Admin\Provider;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreProvider extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.provider.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string'],
            'email' => ['required', 'email', 'string'],
            'phone' => ['sometimes', 'integer', 'regex:/^\d{10}$/'],
            'vendor_id' => ['required','array'],
            'vehicle_id' => ['nullable', 'integer'],
            'driver_id' => ['nullable', 'integer'],
            'assistant_id' => ['nullable', 'integer'],
            'admin_id'=>['nullable','integer'],
            'special_assistant_id'=>['nullable','integer'],
            'type'=>['nullable'],
            'country_code'=>['required'],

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
            'name.required' => 'The name field is required.',
            'email.required' => 'The email field is required.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'The phone field is required.',
            'phone.integer' => 'The phone field a number only.',
            'phone.regex' => 'The phone number must be exactly 10 digits.',
            'vendor_id.required' => 'The vendor ID field is required.',
            // 'vendor_id.integer' => 'Please enter a valid vendor ID.',
            'vehicle_id.required' => 'The Vehicle field is required.',
            'vehicle_id.integer' => 'Please enter a valid Vehicle.',
            'driver_id.required' => 'The Driver field is required.',
            'driver_id.integer' => 'Please enter a valid Driver.',
            'assistant_id.required' => 'The Assistant field is required.',
            'assistant_id.integer' => 'Please enter a valid Assistant.',
            'country_code.required' => 'Please Select Country Code.'
        ];
    }
}
