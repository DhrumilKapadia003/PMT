<?php

namespace App\Http\Requests\Admin\SpecialAssistance;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateSpecialAssistance extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.special-assistance.edit', $this->specialAssistance);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string'],
            // 'status' => ['sometimes', 'boolean'],
            'status' => [
                    'nullable',
                    'boolean',
                    function ($attribute, $value, $fail) {
                        if ($this->specialAssistance->is_archive == 1) {
                            $fail('Cannot change status for an archived Special Assistant.');
                        }
                    }
                ],
            'created_by'=>['nullable','integer'],
           'city_prices' => ['nullable', 'array'], // Ensure city_prices is an array
            'city_prices.*.city_id' => ['nullable', 'integer'],
            'city_prices.*.service_id' => ['nullable'],
            'city_prices.*.price_type' => ['nullable', 'string', 'in:Fixed,Time & Distance,Range Wise'],

            // **Validation for Fixed Price Type**
            'city_prices.*.fixed_price' => [
                'nullable', 'numeric', 'min:0'
            ],

            // **Validation for Time & Distance Price Type**
            'city_prices.*.base_price' => [
                'nullable', 'numeric', 'min:0'
            ],
            'city_prices.*.visit_price' => [
                'nullable', 'numeric', 'min:0'
            ],
            'city_prices.*.price_per_mile' => [
                'nullable', 'numeric', 'min:0'
            ],

            // **Validation for Range Wise Price Type**
            'city_prices.*.ranges' => ['nullable', 'array'],
            'city_prices.*.ranges.*.from' => ['nullable', 'numeric', 'min:0'],
            'city_prices.*.ranges.*.to' => ['nullable', 'numeric', 'min:0'],
            'city_prices.*.ranges.*.price' => ['nullable', 'numeric', 'min:0'],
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
            'name.required' => 'The name field is required.',
            'name.string' => 'The name must be a string.',
            'status.required' => 'The status field is required.',
            'status.boolean' => 'The status must be true or false.',
            'created_by.integer' => 'The created by must be an integer.',
            'city_prices.*.city_id.required' => 'The City field is required.',
                'city_prices.*.service_id.required' => 'The Service field is required.',
                'city_prices.*.price_type.required' => 'The Price Type is required.',
                'city_prices.*.price_type.in' => 'Invalid Price Type. Allowed values: Fixed, Time & Distance, Range Wise.',

                // Fixed Price
                'city_prices.*.fixed_price.required_if' => 'Fixed Price is required when Price Type is Fixed.',
                'city_prices.*.fixed_price.numeric' => 'Fixed Price must be a valid number.',
                'city_prices.*.fixed_price.min' => 'Fixed Price must be at least 0.',

                // Time & Distance
                'city_prices.*.base_price.required_if' => 'Base Price is required when Price Type is Time & Distance.',
                'city_prices.*.base_price.numeric' => 'Base Price must be a valid number.',
                'city_prices.*.base_price.min' => 'Base Price must be at least 0.',

                'city_prices.*.visit_price.required_if' => 'Visit Price is required when Price Type is Time & Distance.',
                'city_prices.*.visit_price.numeric' => 'Visit Price must be a valid number.',
                'city_prices.*.visit_price.min' => 'Visit Price must be at least 0.',

                'city_prices.*.price_per_mile.required_if' => 'Price Per Mile is required when Price Type is Time & Distance.',
                'city_prices.*.price_per_mile.numeric' => 'Price Per Mile must be a valid number.',
                'city_prices.*.price_per_mile.min' => 'Price Per Mile must be at least 0.',

                // Range Wise Pricing
                'city_prices.*.ranges.required_if' => 'Pricing Ranges are required when Price Type is Range Wise.',
                'city_prices.*.ranges.array' => 'Ranges must be an array.',

                'city_prices.*.ranges.*.from.required_with' => 'The "From" value is required for each range.',
                'city_prices.*.ranges.*.from.numeric' => 'The "From" value must be a valid number.',
                'city_prices.*.ranges.*.from.min' => 'The "From" value must be at least 0.',

                'city_prices.*.ranges.*.to.required_with' => 'The "To" value is required for each range.',
                'city_prices.*.ranges.*.to.numeric' => 'The "To" value must be a valid number.',
                'city_prices.*.ranges.*.to.min' => 'The "To" value must be at least 0.',

                'city_prices.*.ranges.*.price.required_with' => 'The Price value is required for each range.',
                'city_prices.*.ranges.*.price.numeric' => 'The Price must be a valid number.',
                'city_prices.*.ranges.*.price.min' => 'The Price must be at least 0.',
        ];
    }
}
