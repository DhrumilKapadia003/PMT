<?php

namespace App\Http\Requests\Admin\VendorServicePrice;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateVendorServicePrice extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.vendor-service-price.edit', $this->vendorServicePrice);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'vendor_id' => ['nullable', 'string'],
            'special_assistant_id' => ['nullable', 'integer'],
            'city_id' => ['nullable', 'integer'],
            'service_id' => ['nullable', 'integer'],
            'price_type' => ['nullable', 'string'],
            'price' => ['nullable', 'numeric'],
            'from' => ['nullable', 'integer'],
            'to' => ['nullable', 'integer'],
            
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
