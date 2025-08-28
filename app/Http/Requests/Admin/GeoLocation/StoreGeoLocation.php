<?php

namespace App\Http\Requests\Admin\GeoLocation;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreGeoLocation extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.geo-location.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'location_name' => ['required','string'],
            'address' => ['required', 'string'],
            'geo_fence' => ['nullable', 'integer'],
            'latitude' => ['required', 'numeric'],
            'longitude' => ['required', 'numeric'],
            'status' => ['required', 'boolean'],
            'created_by' => ['nullable']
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
            'status.required' => 'The status field is required.',
            'status.boolean' => 'The status must be true or false.',
            'latitude.required' => 'The latitude field is required.',
            'latitude.boolean' => 'The latitude must be numeric.',
            'longitude.required' => 'The longitude field is required.',
            'longitude.boolean' => 'The longitude must be numeric.',
        ];
    }
}
