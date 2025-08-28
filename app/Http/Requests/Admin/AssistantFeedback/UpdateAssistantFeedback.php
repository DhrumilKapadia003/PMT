<?php

namespace App\Http\Requests\Admin\AssistantFeedback;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateAssistantFeedback extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.assistant-feedback.edit', $this->assistantFeedback);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'from_id' => ['sometimes', 'integer'],
            'to_id' => ['sometimes', 'integer'],
            'job_id' => ['sometimes', 'integer'],
            'rating' => ['sometimes', 'numeric'],
            'feedback' => ['sometimes', 'string'],
            'status' => ['sometimes', 'integer'],
            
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
