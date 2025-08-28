<?php

namespace App\Http\Requests\Admin\AssistantAvailbility;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Contracts\Validation\Validator;

class StoreAssistantAvailbility extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.assistant-availbility.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'availabilities.*.assistant_id' => ['required', 'integer'],
            'availabilities.*.days' => ['required', 'integer'],
            'availabilities.*.start_time' => ['nullable', 'date_format:H:i'],
            'availabilities.*.end_time' => ['nullable', 'date_format:H:i'],
            'availabilities.*.created_by' => ['nullable', 'integer'],
            'availabilities.*.from_day' => ['nullable'],
            'availabilities.*.to_day' => ['nullable'],
        ];
    }

    /**
     * Modify input data.
     *
     * @return array
     */
    public function getSanitized(): array
    {
        return $this->validated();
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'availabilities.*.start_time.date_format' => 'Start time must be in HH:mm format.',
            'availabilities.*.end_time.date_format' => 'End time must be in HH:mm format.',
        ];
    }

    /**
     * Add custom validation logic after the default validation.
     *
     * @param \Illuminate\Contracts\Validation\Validator $validator
     */
    public function withValidator(Validator $validator)
    {
        $availabilities = $this->input('availabilities', []);

        foreach ($availabilities as $availability) {
            $exists = DB::table('assistant_availbility')
                ->where('assistant_id', $availability['assistant_id'])
                ->where('days', $availability['days'])
                ->where('start_time', $availability['start_time'])
                ->where('end_time', $availability['end_time'])
                ->exists();

            if ($exists) {
                $validator->after(function ($validator) {
                    $validator->errors()->add('availabilities', 'This Assistant availability already Added for this day for this assistant.');
                });
            }
        }

        $assistantId = $availabilities[0]['assistant_id'] ?? null;

        if ($assistantId) {
            $existingCount = DB::table('assistant_availbility')
                ->where('assistant_id', $assistantId)
                ->count();

            $newCount = count($availabilities);

            if (($existingCount + $newCount) > 7) {
                $validator->after(function ($validator) {
                    $validator->errors()->add('availabilities', 'An assistant cannot have more than 7 days of availability.');
                });
            }
        }
    }
}
