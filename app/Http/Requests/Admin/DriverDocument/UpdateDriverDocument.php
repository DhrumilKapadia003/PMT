<?php

namespace App\Http\Requests\Admin\DriverDocument;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateDriverDocument extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.driver-document.edit', $this->driverDocument);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $adminId = auth()->guard('admin')->user()->id;

        return [
            'document_name' => ['sometimes', 'string',Rule::unique('driver_documents')->where(function ($query) use ($adminId) {
                return $query->where('created_by', $adminId)
                             ->where('id', '!=', $this->driverDocument->id);
            })],
            'status' => ['nullable', 'boolean'],
            'expire_date_check' => ['boolean'],
            'is_general' => ['nullable'],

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
            'document_name.required' => 'The document name is required.',
            'document_name.string' => 'The document name must be a string.',
            // 'document_name.unique' => 'The document name is already taken.',
            // 'status.required' => 'The status field is required.',
            // 'status.boolean' => 'The status must be a boolean value.',
        ];
    }
}
