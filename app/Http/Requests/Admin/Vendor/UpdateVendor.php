<?php


namespace App\Http\Requests\Admin\Vendor;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateVendor extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.vendor.edit', $this->vendor);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {

        $vendorid = $this->route('vendor');

        // dd($vendorid);

        $vendorId = $this->vendor ? $this->vendor->id : null;
        $adminId = auth()->guard('admin')->user()->id;

        if ($adminId == 1) {
            return [
                'name' => ['nullable', 'string'],
                'email' => [
                    'nullable',
                    'email',
                    Rule::unique('vendors')->ignore($vendorId)
                ],
                'number' => ['nullable', 'integer', 'regex:/^\d{10}$/'],
                'address' => ['nullable', 'string'],
                // 'status' => ['nullable', 'boolean'],
                'status' => [
                    'nullable',
                    'boolean',
                    function ($fail) {
                        if ($this->vendor->is_archive == 1) {
                            $fail('Cannot change status for an archived Vendor.');
                        }
                    }
                ],
                'code' => ['nullable', 'string', Rule::unique('vendors')
                    ->where(function ($query) use ($adminId) {
                        return $query->where('created_by', $adminId);
                    })
                    ->ignore($vendorId)],
                'agency' => ['nullable', 'string', Rule::unique('vendors')
                    ->where(function ($query) use ($adminId) {
                        return $query->where('created_by', $adminId);
                    })
                    ->ignore($vendorId)],
                'contract_start_date' => ['required', 'date'],
                'contract_end_date' => ['required', 'date', 'after:contract_start_date'],
                'admin_id' => ['nullable', 'integer'],
                'admin_vendor_id' => ['nullable', 'integer'],
                'vendor_type' => ['nullable', 'string'],
                'country_code' => ['nullable'],
                'created_by' => ['nullable', 'integer'],
                'city_id' => ['nullable', 'integer'],
                'service_id' => ['nullable', 'integer'],
                'price' => ['nullable'],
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
                'city_prices.*.ranges.*.from' => ['nullable', 'numeric', 'min:0'],
                'city_prices.*.ranges.*.to' => ['nullable', 'numeric', 'min:0'],
                'city_prices.*.ranges.*.price' => ['nullable', 'numeric', 'min:0'],
                'type' => ['nullable', 'string'],
            ];
        } else {
            return [
                'name' => ['nullable', 'string'],
                'contract_start_date' => ['required', 'date'],
                'contract_end_date' => ['required', 'date', 'after:contract_start_date'],
                'admin_vendor_id' => ['nullable', 'integer'],
                'vendor_type' => ['nullable', 'string'],
                // 'city_prices.*.city_id' => ['nullable', 'integer'],
                // 'city_prices.*.service_id' => ['nullable', 'integer'],
                // 'city_prices.*.price' => ['nullable'],
                // 'city_prices.*.price.*' => ['nullable', 'numeric'],
                // 'city_prices.*.price_type' => ['nullable', 'string'],
                // 'city_prices.*.base_price' => ['nullable', 'numeric'],
                // 'city_prices.*.visit_price' => ['nullable', 'numeric'],
                // 'city_prices.*.price_per_mile' => ['nullable', 'numeric'],
                // 'city_prices.*.from.*' => ['nullable', 'string'],
                // 'city_prices.*.to.*' => ['nullable', 'string'],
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
                'city_prices.*.ranges.*.from' => ['nullable', 'numeric', 'min:0'],
                'city_prices.*.ranges.*.to' => ['nullable', 'numeric', 'min:0'],
                'city_prices.*.ranges.*.price' => ['nullable', 'numeric', 'min:0'],
                // 'city_id' => [
                //     'sometimes',
                //     'integer',
                //     Rule::unique('vendors')->ignore($this->route('vendors'))->where(function ($query) use ($vendorId) {
                //         return $query->where('city_id', $this->city_id);
                //     })
                // ],
                // 'service_id' => [
                //     'sometimes',
                //     'integer',
                //     Rule::unique('vendors')->ignore($this->route('vendors'))->where(function ($query) use ($vendorId) {
                //         return $query->where('service_id', $this->service_id)
                //                      ->where('city_id', $this->city_id)
                //                    ;
                //     })
                // ],
                // 'city_id' => [
                //     'sometimes',
                //     'integer',
                //     // Rule::unique('vendors')->ignore($vendorId)->where(function ($query) use ($vendorId) {
                //     //     return $query->where('city_id', $this->city_id);
                //     // })
                // ],
                // 'service_id' => [
                //     'sometimes',
                //     'integer',
                //     // Rule::unique('vendors')->ignore($vendorId)->where(function ($query) use ($vendorId) {
                //     //     return $query->where('service_id', $this->service_id)
                //     //                  ->where('city_id', $this->city_id);
                //     // })
                // ],
                'price' => ['nullable'],
                'status' => [
                    'nullable',
                    'boolean',
                    function ($fail) {
                        if ($this->vendor->is_archive == 1) {
                            $fail('Cannot change status for an archived Vendor.');
                        }
                    }
                ],
                'base_price' => ['nullable'],
                'visit_price' => ['nullable'],
                'price_per_mile' => ['nullable',],
                'price_type' => ['nullable'],
            ];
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

        // Add your code for manipulation with request data here

        return $sanitized;
    }

    public function messages()
    {
        $adminId = auth()->guard('admin')->user()->id;
        if ($adminId == 1) {
            return [
                'name' => 'The Name should be required',
                'email.required' => 'The email should be required',
                'email.unique' => 'The email should be unique',
                'number.required' => 'The number should be required',
                'number.regex' => 'The number must be exactly 10 digits.',
                'code.unique' => 'The code has already been taken.',
                'agency.unique' => 'The agency has already been taken.',
                'contract_end_date.after' => 'The contract end date must be a date after or not equal to the contract start date.',

            ];
        } else {
            return [
                // 'name.required' => 'The Name should be required',
                'city_id.unique' => 'The city has already been added for this vendor.',
                'service_id.unique' => 'The service has already been added for this vendor.',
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

                'contract_end_date.after' => 'The contract end date must be a date after or not equal to the contract start date.',

            ];
        }
    }
}
