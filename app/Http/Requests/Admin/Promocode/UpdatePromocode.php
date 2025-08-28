<?php

namespace App\Http\Requests\Admin\Promocode;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdatePromocode extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.promocode.edit', $this->promocode);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'coupon_code' => ['sometimes', 'string'],
            'description' => ['sometimes', 'string'],
            'discount' => ['sometimes', 'numeric'],
            'discount_type' => ['nullable', 'boolean'],
            'validity' => ['sometimes', 'boolean'],
           // 'activation_date' => ['nullable', 'date'],
            'activation_date' => ['nullable'],
            'expiry_date' => ['nullable', 'date'],
            'usage_limit' => ['sometimes', 'integer'],
            'status' => ['sometimes', 'boolean'],
            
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
