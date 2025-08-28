<?php

namespace App\Http\Requests\Admin\VendorSetPricing;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateVendorSetPricing extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.vendor-set-pricing.edit', $this->vendorSetPricing);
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
            'created_by' => ['nullable', 'integer'],
            'city' => ['nullable', 'string'],
            'service_id' => ['nullable', 'integer'],
            'price_type' => ['nullable', 'string'],
            'from' => ['nullable', 'string'],
            'to' => ['nullable', 'string'],
            'price' => ['nullable', 'string'],
            'base_price' => ['nullable', 'string'],
            'visit_price' => ['nullable', 'string'],
            'price_per_mile' => ['nullable', 'string'],
            'fixed_price' => ['nullable', 'string'],
            'status' => ['nullable', 'integer'],
            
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
