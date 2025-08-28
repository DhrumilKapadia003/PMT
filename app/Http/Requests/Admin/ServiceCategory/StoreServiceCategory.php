<?php

namespace App\Http\Requests\Admin\ServiceCategory;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreServiceCategory extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.service-category.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'service_category_id' => ['nullable', 'string'],
            'category_name' => ['required', 'string'],
            'category_name_french' => ['nullable', 'string'],
            'category_name_spanish' => ['nullable', 'string'],
            'category_name_swati' => ['nullable', 'string'],
            'category_type' => ['required', 'boolean'],
            'level_type' => ['nullable', 'boolean'],
            'level_amount' => ['nullable', 'numeric'],
            'priority' => ['nullable', 'integer','min:0'],
            'status' => ['required', 'boolean'],
            'created_by'=>['nullable']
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
     * Custom messages for validation errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'priority.integer' => 'The priority must be an integer value.',
            'priority.min' => 'The priority must be at least 0.',

            // Additional custom messages for other fields can be added here
            'category_name.required' => 'The category name is required.',
            'category_type.required' => 'The category type is required.',
            'status.required' => 'The status field is required.',
        ];
    }
}
