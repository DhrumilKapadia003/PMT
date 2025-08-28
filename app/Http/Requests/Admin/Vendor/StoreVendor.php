<?php

namespace App\Http\Requests\Admin\Vendor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreVendor extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.vendor.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */

    public function rules(): array
    {
        $adminId = auth()->guard('admin')->user()->id;

        if ($adminId == 1) {
            return [
                'name' => ['required', 'string'],
                'email' => ['required', 'email', Rule::unique('vendors')->where(function ($query) use ($adminId) {
                    return $query->where('created_by', $adminId);
                })],
                'number' => ['required', 'integer', 'regex:/^\d{10}$/'],
                'address' => ['nullable', 'string'],
                'status' => ['required', 'boolean'],
                'code' => ['nullable', 'string', Rule::unique('vendors')->where(function ($query) use ($adminId) {
                    return $query->where('created_by', $adminId);
                })],
                'agency' => ['nullable', 'string', Rule::unique('vendors')->where(function ($query) use ($adminId) {
                    return $query->where('created_by', $adminId);
                })],
                'contract_start_date' => ['required'],
                'contract_end_date' => ['nullable', 'date', 'after:contract_start_date'],
                'admin_id' => ['nullable', 'integer'],
                'country_code' => ['nullable', 'string'],
                'created_by' => ['nullable', 'integer'],
                'city_id' => ['nullable', 'integer'],
                'service_id' => ['nullable', 'integer'],
                'price' => ['nullable', 'integer'],
                'city_prices' => ['nullable', 'array'], // Ensure city_prices is an array
                'city_prices.*.city_id' => ['nullable', 'integer'],
                'city_prices.*.service_id' => ['nullable', 'integer'],
                'city_prices.*.price_type' => ['nullable', 'string', 'in:Fixed,Time & Distance,Range Wise'],

                // **Validation for Fixed Price Type**
                'city_prices.*.fixed_price' => [
                    'nullable',
                    'numeric',
                    'min:0'
                ],

                // **Validation for Time & Distance Price Type**
                'city_prices.*.base_price' => [
                    'nullable',
                    'numeric',
                    'min:0'
                ],
                'city_prices.*.visit_price' => [
                    'nullable',
                    'numeric',
                    'min:0'
                ],
                'city_prices.*.price_per_mile' => [
                    'nullable',
                    'numeric',
                    'min:0'
                ],

                // **Validation for Range Wise Price Type**
                'city_prices.*.ranges' => ['nullable', 'array'],
                'city_prices.*.ranges.*.from' => ['nullable', 'min:0'],
                'city_prices.*.ranges.*.to' => ['nullable', 'min:0'],
                'city_prices.*.ranges.*.price' => ['nullable', 'numeric', 'min:0'],
                'type' => ['nullable', 'string'],
            ];
        } else {
            $rules = [
                'name' => ['nullable', 'string'],
                'latitude' => ['nullable'],
                'longitude' => ['nullable'],
                'contract_start_date' => ['required'],
                'contract_end_date' => ['nullable', 'date', 'after:contract_start_date'],
                'city_id' => ['nullable', 'integer'],
                'admin_vendor_id' => ['nullable', 'integer'],
                'vendor_type' => ['nullable', 'string'],
                'service_id' => ['nullable', 'integer'],
                'price' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
                'status' => ['nullable'],
                'price_type' => ['nullable', 'integer'],

                'city_prices' => ['nullable', 'array'], // Ensure city_prices is an array
                'city_prices.*.city_id' => ['nullable', 'integer'],
                'city_prices.*.service_id' => ['nullable', 'integer'],
                'city_prices.*.price_type' => ['nullable', 'string', 'in:Fixed,Time & Distance,Range Wise'],

                // **Validation for Fixed Price Type**
                'city_prices.*.fixed_price' => [
                    'nullable',
                    'numeric',
                    'min:0'
                ],

                // **Validation for Time & Distance Price Type**
                'city_prices.*.base_price' => [
                    'nullable',
                    'numeric',
                    'min:0'
                ],
                'city_prices.*.visit_price' => [
                    'nullable',
                    'numeric',
                    'min:0'
                ],
                'city_prices.*.price_per_mile' => [
                    'nullable',
                    'numeric',
                    'min:0'
                ],

                // **Validation for Range Wise Price Type**
                'city_prices.*.ranges' => ['nullable', 'array'],
                'city_prices.*.ranges.*.from' => ['nullable', 'min:0'],
                'city_prices.*.ranges.*.to' => ['nullable', 'min:0'],
                'city_prices.*.ranges.*.price' => ['nullable', 'numeric', 'min:0'],

            ];



            return $rules;
        }
    }




    /**
     * Modify input data
     *
     * @return array
     */
    public function getSanitized(): array
    {
        $sanitized = $this->validated();

        return $sanitized;
    }


    public function messages()
    {
        $adminId = auth()->guard('admin')->user()->id;
        if ($adminId == 1) {
            return [
                'name.required' => 'The Name should be required',
                'email.required' => 'The email should be required',
                'number.required' => 'The number should be required',
                'number.regex' => 'The number must be exactly 10 digits.',
                'code.unique' => 'The code has already been taken.',
                'agency.unique' => 'The agency has already been taken.',
                'price.numeric' => 'The price must be a number.',
                'price.min' => 'The price must be at least 0.',
                'price.max' => 'The price may not be greater than 999999.99.',
                'contract_end_date.after' => 'The contract end date must be a date after or not equal to the contract start date.',

            ];
        } else {
            return [
                'price.min' => 'The price must be at least 0.',
                'price.max' => 'The price may not be greater than 999999.99.',

                'contract_start_date' => 'The Contract start Date is Required!',
                'contract_end_date.required' => 'The Contract End Date is Required!',
                'contract_end_date.after' => 'The contract end date must be a date after or not equal to the contract start date.',

                'price.required' => 'The Price is Required!',
                // City Prices Fields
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
}
