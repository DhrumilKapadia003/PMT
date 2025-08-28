<?php

namespace App\Http\Requests\Admin\DriverProof;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateDriverProof extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.driver-proof.edit', $this->driverProof);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'driver_id' => ['nullable', 'integer'],
            'document_id' => ['sometimes', 'integer'],
            // 'expiry_date' => ['nullable', 'date'],
            'expiry_date' => [
                    'nullable',

                    // 'after:issue_date', // expiry_date must be after issue_date
                    // function ($attribute, $value, $fail) {
                    //     if (request('issue_date') && $value == request('issue_date')) {
                    //         $fail('The expiry date and issue date must not be the same.');
                    //     }
                    // }
            ],
            'status' => ['required', 'integer'],
            'remark' => ['nullable'],
            'created_by'=>['nullable','integer'],
            'issue_date'=>['nullable','date']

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

    public function messages():array{
        return [
            'expiry_date.after'=> 'The Expiry date must be a date after or not equal to the Issue Date.'
        ];
    }
}
