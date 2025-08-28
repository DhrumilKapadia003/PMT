<?php

namespace App\Http\Requests\Admin\CancellationPolicy;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreCancellationPolicy extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows(ability: 'admin.cancellation-policy.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'provider_id' => ['nullable'],
            'job_id' => ['nullable'],
            'type' => ['required', 'string'],
            'time_base_hour' => ['nullable', 'integer'],
            'time_base_minutes' => ['nullable', 'integer'],
            'fixed_amount_hour' => ['nullable', 'integer'],
            'fixed_amount_minutes' => ['nullable', 'integer'],
            'percentage_fee' => ['nullable', 'string'],
            'fixed_fee' => ['nullable', 'string'],
            'vendor_id' => ['nullable'],
            'service_id' => ['required', 'array'],
            'service_id.*.id' => ['required', 'integer', 'exists:services,id'],

            // 'cancelled_by' => ['required', 'integer'],
            // 'cancelled_by_id' => ['required', 'integer'],
            // 'notes' => ['nullable', 'string'],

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
