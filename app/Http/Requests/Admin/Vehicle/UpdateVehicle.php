<?php

namespace App\Http\Requests\Admin\Vehicle;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateVehicle extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.vehicle.edit', $this->vehicle);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $vehicleId = $this->vehicle->id;
        // dd($vehicleId);

        return [
            // 'category_id' => ['nullable', 'integer'],
            'name' => ['sometimes', 'string'],
            'transport_capacity' => ['sometimes', 'string'],
            // 'status' => ['required', 'boolean'],
            'status' => [
                'nullable',
                'boolean',
                function ($attribute, $value, $fail) {
                    if ($this->vehicle->is_archive == 1) {
                        $fail('Cannot change status for an archived Vehicle.');
                    }
                }
            ],
            'make' => ['sometimes', 'string'],
            'model' => ['sometimes', 'string'],
            'license_plate_number' => ['sometimes', 'string'],
            // 'license_expiry_date' => ['sometimes', 'date'],
            'vendors_id' => ['nullable', 'integer'],
            'garaging_site' => ['nullable', 'string'],
            'service_capacity' => ['nullable'],
            'active_time' => ['sometimes', 'string'],
            'provider_id' => ['nullable', 'integer'],
            'driver_id' => ['nullable', 'integer'],
            'number' => ['nullable'],
            'year_of_make' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'vehicle_type' => ['nullable'],
            'vin_number' => ['nullable', 'string', 'max:17'],
            // 'password' => ['sometimes'],
            'vehicles' => ['required', 'array'],
            'vehicles.*.service_id' => ['required', 'integer', 'exists:services,id'],
            'vehicles.*.service_capacity' => ['required', 'numeric'],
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

        // Add your code for manipulation with request data here

        return $sanitized;
    }

    /**
     * Get the validation messages that apply to the rules.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'vehicle.array' => 'Vehicle must be an array.',
            'vehicle.*.service_category_id.required' => 'The service category is required for each vehicle.',
            'vehicle.*.service_category_id.integer' => 'Each service category ID must be an integer.',
            'vehicle.*.service_category_id.exists' => 'The selected service category is invalid.',
            'vehicle.*.service_capacity.string' => 'The service capacity must be a string.',
            'category_id.integer' => 'The category ID must be an integer.',
            'name.string' => 'The name must be a string.',
            'transport_capacity.string' => 'The transport capacity must be a string.',
            'status.integer' => 'The status must be an integer.',
            'make.string' => 'The make must be a string.',
            'model.string' => 'The model must be a string.',
            'license_plate_number.string' => 'The license plate number must be a string.',
            'license_expiry_date.date' => 'The license expiry date must be a valid date.',
            'license_expiry_date.unique' => 'The license expiry date has already been taken.',
            'vendors_id.integer' => 'The vendor ID must be an integer.',
            'garaging_site.string' => 'The garaging site must be a string.',
            'active_time.string' => 'The active time must be a string.',
            'provider_id.integer' => 'The provider ID must be an integer.',
            'number.regex' => 'The number must be between 1 and 9.',
            'year_of_make.integer' => 'The year of make must be an integer.',
            'year_of_make.min' => 'The year of make must be no earlier than 1900.',
            'year_of_make.max' => 'The year of make must be no later than the current year.',
            'vin_number.max' => 'The VIN number cannot exceed 17 characters.',
            'vehicles.*.service_id.required' => 'The service field is required.',
            'vehicles.*.service_capacity.required' => 'The service capacity is required.',
            'vehicles.*.service_capacity.numeric' => 'The service capacity must be a number.',
        ];
    }
}
