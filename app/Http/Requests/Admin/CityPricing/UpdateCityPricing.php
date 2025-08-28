<?php

namespace App\Http\Requests\Admin\CityPricing;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateCityPricing extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.city-pricing.edit', $this->cityPricing);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        // return [
        //     'city_id' => ['nullable', 'integer'],
        //     'service_id' => ['nullable', 'integer'],
        //     'price' => ['sometimes', 'numeric'],
            
        // ];
        return [
            'city_id.*' => ['nullable', 'integer'],
            'service_id.*' => ['nullable', 'integer'],
            'price.*' => ['sometimes', 'numeric'],
            'created_by.*' => ['nullable', 'numeric'],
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
