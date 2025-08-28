<?php

namespace App\Http\Requests\Admin\InspectionForm;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreInspectionForm extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.inspection-form.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'service_id' => ['required', 'array'], // Ensure service_id is required and an array
            'service_id.*' => ['required', 'integer', 'exists:services,id'],
            'questions' => ['nullable', 'string'],
            'questions_type' => ['nullable'],
            'checkbox_question' => ['nullable'],
            'is_critical' => ['nullable'],
            'checkbox_critical' => ['nullable'],
            'status_type' => ['nullable', 'integer'],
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
