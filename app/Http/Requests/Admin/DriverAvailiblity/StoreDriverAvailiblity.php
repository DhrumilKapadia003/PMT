<?php

namespace App\Http\Requests\Admin\DriverAvailiblity;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use App\Rules\NoOverlappingTimes;

class StoreDriverAvailiblity extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.driver-availiblity.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    // public function rules(): array
    // {
    //     return [
    //         'driver_id' => ['required', 'integer'],
    //         'days' => ['required', 'integer'],
    //         'start_time' => ['required', 'date_format:H:i:s'],
    //         'end_time' => ['required', 'date_format:H:i:s'],

    //     ];
    // }

    public function rules(): array
    {
        // dd($this->all());

        return [
            // 'availabilities' => ['required', 'array'],
            // 'availabilities' => ['array'],
            // 'availabilities' => ['array', new NoOverlappingTimes($this->availabilities)],
            'availabilities.*.driver_id' => ['required', 'integer'],
            'availabilities.*.days' => ['required', 'integer'],
            'availabilities.*.start_time' => ['required', 'date_format:H:i:s'],
            'availabilities.*.end_time' => ['required', 'date_format:H:i:s'],
            'availabilities.*.from_day' => ['nullable'],
            'availabilities.*.to_day' => ['nullable'],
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


    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $availabilities = $this->input();

            foreach ($availabilities as $index => $availability) {
                $start = $availability['start_time'] ?? null;
                $end = $availability['end_time'] ?? null;

                if (!$start || !$end) {
                    continue;
                }

                try {
                    // Parse using "H:i" since your format is like "07:00"
                    $startTime = \Carbon\Carbon::createFromFormat('H:i', $start);
                    $endTime = \Carbon\Carbon::createFromFormat('H:i', $end);
                } catch (\Exception $e) {
                    $validator->errors()->add("{$index}.start_time", 'Invalid time format.');
                    continue;
                }

                // ✅ Reject if end time is earlier than or equal to start time
                if ($endTime->lessThanOrEqualTo($startTime)) {
                    $validator->errors()->add(
                        "{$index}.end_time",
                        'End time must be after start time and cannot be on the next day.'
                    );
                }
            }
        });
    }
}
