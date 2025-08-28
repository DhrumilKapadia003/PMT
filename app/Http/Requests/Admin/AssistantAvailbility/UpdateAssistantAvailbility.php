<?php

namespace App\Http\Requests\Admin\AssistantAvailbility;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateAssistantAvailbility extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.assistant-availbility.edit', $this->assistantAvailbility);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'assistant_id' => ['sometimes', 'integer'],
            'days' => ['sometimes', 'integer'],
            'start_time' => ['nullable'],
            'end_time' => ['nullable'],
            'created_by'=>['nullable','integer']
        ];
    }


     /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'start_time.date_format' => 'The start time must be in the format HH:mm.',
            'end_time.date_format' => 'The end time must be in the format HH:mm.',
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
        
        return $sanitized;
    }
}
