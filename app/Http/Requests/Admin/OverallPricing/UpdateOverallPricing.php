<?php

namespace App\Http\Requests\Admin\OverallPricing;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateOverallPricing extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.overall-pricing.edit', $this->overallPricing);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'city_prices.city' => ['required'],
            'city_prices.service_id' => ['required', 'exists:services,id'],
            'city_prices.price_type' => ['required', Rule::in(['Fixed', 'Time & Distance', 'Range Wise'])],
    
            // Validation for Fixed Price
            'city_prices.fixed_price' => ['nullable', 'numeric', 'min:0', function ($attribute, $value, $fail) {
                if ($this->input('city_prices.price_type') === 'Fixed' && empty($value)) {
                    $fail('The fixed price is required when price type is Fixed.');
                }
            }],
    
            // Validation for Time & Distance
            'city_prices.base_price' => ['nullable', 'numeric', 'min:0', function ($attribute, $value, $fail) {
                if ($this->input('city_prices.price_type') === 'Time & Distance' && empty($value)) {
                    $fail('The base price is required when price type is Time & Distance.');
                }
            }],
            'city_prices.visit_price' => ['nullable', 'numeric', 'min:0', function ($attribute, $value, $fail) {
                if ($this->input('city_prices.price_type') === 'Time & Distance' && empty($value)) {
                    $fail('The visit price is required when price type is Time & Distance.');
                }
            }],
            'city_prices.price_per_mile' => ['nullable', 'numeric', 'min:0', function ($attribute, $value, $fail) {
                if ($this->input('city_prices.price_type') === 'Time & Distance' && empty($value)) {
                    $fail('The price per mile is required when price type is Time & Distance.');
                }
            }],
    
            // Validation for Range Wise
            'city_prices.ranges' => ['nullable', 'array', function ($attribute, $value, $fail) {
                if ($this->input('city_prices.price_type') === 'Range Wise' && empty($value)) {
                    $fail('At least one range is required when price type is Range Wise.');
                }
            }],
            'city_prices.ranges.*.from' => ['nullable', 'numeric', 'min:0', function ($attribute, $value, $fail) {
                if ($this->input('city_prices.price_type') === 'Range Wise' && empty($value)) {
                    $fail('The "from" field is required for each range.');
                }
            }],
            'city_prices.ranges.*.to' => ['nullable', 'numeric', 'min:0', function ($attribute, $value, $fail) {
                if ($this->input('city_prices.price_type') === 'Range Wise' && empty($value)) {
                    $fail('The "to" field is required for each range.');
                }
            }],
            'city_prices.ranges.*.price' => ['nullable', 'numeric', 'min:0', function ($attribute, $value, $fail) {
                if ($this->input('city_prices.price_type') === 'Range Wise' && empty($value)) {
                    $fail('The price field is required for each range.');
                }
            }],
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
    public function messages()
    {
        return [
            'city_prices.city.required' => 'The city field is required.',
            'city_prices.city.exists' => 'The selected city is invalid.',
            
            'city_prices.service_id.required' => 'The service field is required.',
            'city_prices.service_id.exists' => 'The selected service is invalid.',
            
            'city_prices.price_type.required' => 'The price type field is required.',
            'city_prices.price_type.in' => 'The selected price type is invalid.',
            
            'city_prices.fixed_price.numeric' => 'The fixed price must be a number.',
            'city_prices.fixed_price.min' => 'The fixed price must be at least 0.',
            
            'city_prices.base_price.numeric' => 'The base price must be a number.',
            'city_prices.base_price.min' => 'The base price must be at least 0.',
            
            'city_prices.visit_price.numeric' => 'The visit price must be a number.',
            'city_prices.visit_price.min' => 'The visit price must be at least 0.',
            
            'city_prices.price_per_mile.numeric' => 'The price per mile must be a number.',
            'city_prices.price_per_mile.min' => 'The price per mile must be at least 0.',
            
            'city_prices.ranges.array' => 'The ranges field must be an array.',
            
            'city_prices.ranges.*.from.numeric' => 'The "From" field must be a number.',
            'city_prices.ranges.*.from.min' => 'The "From" value must be at least 0.',
            
            'city_prices.ranges.*.to.numeric' => 'The "To" field must be a number.',
            'city_prices.ranges.*.to.min' => 'The "To" value must be at least 0.',
            
            'city_prices.ranges.*.price.numeric' => 'The range price must be a number.',
            'city_prices.ranges.*.price.min' => 'The range price must be at least 0.',
        ];
    }
}
