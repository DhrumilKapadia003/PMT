<?php

namespace App\Http\Requests\Admin\Vehicle;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreVehicle extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.vehicle.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'category_id' => ['nullable', 'integer'],
            'service_capacity' => ['nullable', 'integer'],
            'name' => ['required', 'string'],
            'transport_capacity' => ['required', 'string'],
            'status' => ['required', 'boolean'],
            'make' => ['required', 'string'],
            'model' => ['required', 'string'],
            'license_plate_number' => ['required', 'string'],
            'license_expiry_date' => ['nullable'],
            'vendors_id' => ['nullable', 'integer'],
            'garaging_site' => ['nullable', 'string'],
            'active_time' => ['required', 'string'],
            'provider_id' => ['nullable', 'integer'],
            'driver_id' => ['nullable', 'integer'],
            'number' => ['nullable'],
            'created_by' => ['nullable'],
            'year_of_make' => ['nullable', 'integer', 'min:1900', 'max:' . date('Y')],
            'vehicle_type' => ['nullable'],
            'vin_number' => ['nullable', 'string', 'max:17'],
            'password' => ['nullable'],
            'vehicles' => ['required', 'array'],
            'vehicles.*.service_id' => ['required', 'integer', 'exists:services,id'],
            'vehicles.*.service_capacity' => ['required', 'numeric'],
        ];
    }

    public function messages(): array
    {
        return [
            'vehicles.required' => 'At least one vehicle is required.',
            'vehicles.array' => 'Vehicles must be an array.',
            'vehicles.*.service_id.required' => 'The service category is required for each vehicle.',
            'vehicles.*.service_id.integer' => 'Each service category ID must be an integer.',
            'vehicles.*.service_id.exists' => 'The selected service category is invalid.',
            'name.required' => 'The name field is required',
            'name.string' => 'The name must be a string.',
            'service_capacity.required' => 'Service  Capacity Required.',
            'transport_capacity.required' => 'The Transport capacity is Required.',
            'transport_capacity.string' => 'The Transport capacity must be a string.',
            'status.required' => 'The status field is required.',
            'status.integer' => 'The status must be an integer.',
            'make.required' => 'Please Enter The Company Name that made the vehicle.',
            'make.string' => 'The make must be a string.',
            'model.required' => 'Please Enter The vehicle model.',
            'model.string' => 'The model must be a string.',
            'license_plate_number.required' => 'The license plate number field is required.',
            'license_plate_number.string' => 'The license plate number must be a string.',
            // 'license_expiry_date.required' => 'The license expiry date field is required.',
            'license_expiry_date.date' => 'The license expiry date must be a valid date.',
            'vendors_id.integer' => 'The vendor ID must be an integer.',
            'garaging_site.required' => 'The garaging site field is required.',
            'garaging_site.string' => 'The garaging site must be a string.',
            'active_time.required' => 'The active time field is required.',
            'active_time.string' => 'The active time must be a string.',
            'provider_id.integer' => 'The provider ID must be an integer.',
            'number.regex' => 'The number must be a single digit between 1 and 9.', // Fixed error message
            'year_of_make.integer' => 'The year of make must be an integer.',
            'year_of_make.min' => 'The year naof make must be no earlier than 1900.',
            'year_of_make.max' => 'The year of make must be no later than the current year.',
            'vin_number.max' => 'The VIN number cannot exceed 17 characters.',
            'vehicles.*.service_capacity.required' => 'The service capacity is required.',
            'vehicles.*.service_capacity.numeric' => 'The service capacity must be a number.',
        ];
    }
}
