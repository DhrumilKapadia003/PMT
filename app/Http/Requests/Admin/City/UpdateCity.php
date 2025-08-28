<?php

namespace App\Http\Requests\Admin\City;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateCity extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.city.edit', $this->city);
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                Rule::unique('city')->ignore($this->city->id)->where(function ($query) {
                      return $query
                    ->where('created_by', auth()->guard('admin')->user()->id)
                    ->whereNull('deleted_at');
                }),
            ],
            'longitude' => ['nullable'],
            'latitude' => ['nullable'],
        ];
    }

    /**
     * Modify input data
     */
    public function getSanitized(): array
    {
        $sanitized = $this->validated();

        //Add your code for manipulation with request data here

        return $sanitized;
    }

    /**
     * Custom validation messages
     */
    public function messages(): array
    {
        return [
            'name.required' => 'The city is required.',
            'name.unique' => 'You have already added this city.',
        ];
    }
}
