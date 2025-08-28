<?php

namespace App\Http\Requests\Admin\CancellationPolicy;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateCancellationPolicy extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.cancellation-policy.edit', $this->cancellationPolicy);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'provider_id' => ['nullable', 'integer'],
            // 'job_id' => ['nullable', 'integer'],
            'type' => ['nullable', 'string'],
            'time_base_hour' => ['nullable', 'integer'],
            'time_base_minutes' => ['nullable', 'integer'],
            'fixed_amount_hour' => ['nullable', 'string'],
            'fixed_amount_minutes' => ['nullable', 'string'],
            'percentage_fee' => ['nullable', 'string'],
            'fixed_fee' => ['nullable', 'string'],
            'cancelled_by' => ['nullable'],
            'cancelled_by_id' => ['nullable'],
            'service_id' => ['nullable'],
            // 'notes' => ['nullable', 'string'],
            // 'totle_charge' => ['nullable', 'string'],
            // 'status' => ['nullable', 'integer'],
            // 'job_cancel_time' => ['nullable', 'date'],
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
