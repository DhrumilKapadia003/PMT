<?php

namespace App\Http\Requests\Admin\Transaction;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateTransaction extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.transaction.edit', $this->transaction);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'transaction_token' => ['sometimes', 'string'],
            'customer_id' => ['nullable', 'integer'],
            'driver_id' => ['nullable', 'integer'],
            'transaction_type' => ['sometimes', 'string'],
            'transaction_date' => ['nullable', 'date'],
            'transaction_amount' => ['sometimes', 'numeric'],
            'transaction_mode' => ['sometimes', 'string'],
            'card_number' => ['nullable', 'string'],
            'transaction_notes' => ['nullable', 'string'],
            'transaction_notes_ar' => ['nullable', 'string'],
            'strip_response' => ['sometimes', 'string'],
            'transaction_status' => ['sometimes', 'boolean'],
            'assistant_id'=>['nullable','numeric']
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
