<?php

namespace App\Http\Requests\Admin\Promocode;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StorePromocode extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.promocode.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'coupon_code' => ['required', 'string'],
            'description' => ['required', 'string'],
            'discount' => ['required', 'numeric'],
            'discount_type' => ['nullable', 'boolean'],
            'validity' => ['required', 'boolean'],
            // 'activation_date' => ['nullable'],
            'activation_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date'],
            'usage_limit' => ['required', 'integer'],
            'status' => ['required', 'boolean'],
            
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
