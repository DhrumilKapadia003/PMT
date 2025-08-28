<?php

namespace App\Http\Requests\Admin\VendorPricing;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateVendorPricing extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.vendor-pricing.edit', $this->vendorPricing);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'service_id' => ['sometimes', 'integer'],
            'price' => ['sometimes', 'integer'],
            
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
            'service_id.required'=>'The Service should be required',
            'price.required'=>'The Price should be required',
            'price.integer'=>'The Price should be in number',
        ];
    }
}
