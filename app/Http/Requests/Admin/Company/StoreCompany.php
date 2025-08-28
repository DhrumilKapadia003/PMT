<?php

namespace App\Http\Requests\Admin\Company;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreCompany extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.company.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            // 'vendor_id' => ['nullable', 'integer'],
            'provider_id' => ['nullable', 'integer'],
            'address_for_the_business' => ['nullable', 'string'],
            'address_line_2' => ['nullable', 'string'],
            'phone_number' => ['nullable', 'string'],
            // 'vendor_account_manager' => ['nullable', 'string'],
            'email_address' => ['nullable', 'string'],
            'fax_number' => ['nullable', 'string'],
            'state_of_operation' => ['nullable', 'string'],
            'status' => ['required', 'integer'],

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
