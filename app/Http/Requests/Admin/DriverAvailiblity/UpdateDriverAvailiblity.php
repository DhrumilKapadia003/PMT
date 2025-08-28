<?php

namespace App\Http\Requests\Admin\DriverAvailiblity;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;


class UpdateDriverAvailiblity extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.driver-availiblity.edit', $this->driverAvailiblity);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        Validator::extend('date_format_with_seconds', function ($attribute, $value, $parameters, $validator) {
            $formats = ['H:i', 'H:i:s'];
            foreach ($formats as $format) {
                $date = \DateTime::createFromFormat($format, $value);
                if ($date && $date->format($format) === $value) {
                    return true;
                }
            }
            return false;
        });

        return [
            'driver_id' => ['sometimes', 'integer'],
            'days' => ['sometimes', 'integer'],
            'start_time' => ['nullable', 'date_format_with_seconds'],
            'end_time' => ['nullable', 'date_format_with_seconds'],
            'from_day' => ['nullable'],
            'to_day' => ['nullable']
        ];
        // return [
        //     'driver_id' => ['sometimes', 'integer'],
        //     'days' => ['sometimes', 'integer'],
        //     'start_time' => ['nullable', 'date_format:H:i:s'],
        //     'end_time' => ['nullable', 'date_format:H:i:s'],
        //     'from_day'=> ['nullable'],
        //     'to_day'=> ['nullable']
        // ];
    }
    

    /**
     * Modify input data
     *
     * @return array
     */
    public function getSanitized(): array
    {
        $sanitized = $this->validated();
    
        // Trim seconds from start_time and end_time if they are present
        if (isset($sanitized['start_time'])) {
            $sanitized['start_time'] = substr($sanitized['start_time'], 0, 5);
        }
        if (isset($sanitized['end_time'])) {
            $sanitized['end_time'] = substr($sanitized['end_time'], 0, 5);
        }
    
        return $sanitized;
    }
    
    
}
