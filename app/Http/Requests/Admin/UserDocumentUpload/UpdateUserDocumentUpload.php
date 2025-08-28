<?php

namespace App\Http\Requests\Admin\UserDocumentUpload;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateUserDocumentUpload extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.user-document-upload.edit', $this->userDocumentUpload);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'document_name' => ['nullable', 'string'],
            'role' => ['nullable', 'string'],
            'admin_id' => ['nullable', 'integer'],
            // 'image' => ['required'],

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
            'image' => 'The Images is Required',

        ];
    }
}
