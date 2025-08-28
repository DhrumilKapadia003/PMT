<?php

namespace App\Http\Requests\Admin\Service;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateService extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.service.edit', $this->service);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'category_id' => ['sometimes'],
            'service_name' => ['nullable', 'string'],
            'service_name_french' => ['nullable', 'string'],
            'service_name_spanish' => ['nullable', 'string'],
            'service_name_swati' => ['nullable', 'string'],
            'fixed_fare' => ['sometimes', 'numeric'],
            'base_fare' => ['sometimes', 'numeric'],
            'visit_fare' => ['sometimes', 'numeric'],
            'price_per_hour' => ['nullable', 'numeric'],
            'price_per_km' => ['sometimes', 'numeric'],
            'price_per_min' => ['nullable', 'numeric'],
            'user_cancellation_charge' => ['nullable', 'numeric'],
            'user_cancellation_time' => ['nullable', 'integer'],
            'admin_commission' => ['sometimes', 'numeric'],
            'surge_price' => ['sometimes', 'integer'],
            'start_time' => ['nullable', 'string'],
            'end_time' => ['nullable', 'string'],
            'surge_type' => ['nullable', 'string'],
            'surge_value' => ['nullable', 'integer'],
            'amount_type' => ['sometimes', 'integer'],
            'night_surcharge' => ['nullable', 'numeric'],
            'night_surcharge_start' => ['nullable', 'date_format:H:i:s'],
            'night_surcharge_stop' => ['nullable', 'date_format:H:i:s'],
            'night_surchare_rate' => ['nullable', 'numeric'],
            'peektime_surcharge' => ['nullable', 'boolean'],
            'monday_start_time' => ['nullable', 'date_format:H:i:s'],
            'monday_stop_time' => ['nullable', 'date_format:H:i:s'],
            'monday_surcharge' => ['nullable', 'numeric'],
            'tuesday_start_time' => ['nullable', 'date_format:H:i:s'],
            'tuesday_stop_time' => ['nullable', 'date_format:H:i:s'],
            'tuesday_surcharge' => ['nullable', 'numeric'],
            'wednesday_start_time' => ['nullable', 'date_format:H:i:s'],
            'wednesday_stop_time' => ['nullable', 'date_format:H:i:s'],
            'wednesday_surcharge' => ['nullable', 'numeric'],
            'thursday_start_time' => ['nullable', 'date_format:H:i:s'],
            'thursday_stop_time' => ['nullable', 'date_format:H:i:s'],
            'thursday_surcharge' => ['nullable', 'numeric'],
            'friday_start_time' => ['nullable', 'date_format:H:i:s'],
            'friday_stop_time' => ['nullable', 'date_format:H:i:s'],
            'friday_surcharge' => ['nullable', 'numeric'],
            'saturday_start_time' => ['nullable', 'date_format:H:i:s'],
            'saturday_stop_time' => ['nullable', 'date_format:H:i:s'],
            'saturday_surcharge' => ['nullable', 'numeric'],
            'sunday_start_time' => ['nullable', 'date_format:H:i:s'],
            'sunday_stop_time' => ['nullable', 'date_format:H:i:s'],
            'sunday_surcharge' => ['nullable', 'numeric'],
            'status' => ['sometimes', 'boolean'],
            'has_level' => ['nullable', 'integer'],
            'Level_entry' => ['nullable', 'integer'],
            'created_by' => ['nullable'],
            'verification_type' => ['nullable'],
            'verification_typeotp' => ['nullable', 'boolean'],
            'verification_typesignature' => ['nullable', 'boolean'],
            'verification_typenone' => ['nullable', 'boolean'],
            'verification_typedocument' => ['nullable', 'boolean'],
            'otp' => ['nullable'],
            'driver_signature' => ['nullable'],
            'document_id' => ['nullable'],
            'documents.*.document_need_for' => ['required', Rule::in(['driver', 'assistance', 'both', 'none'])],
            // 'selected_documents'=>['nullable'],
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


    public function withValidator($validator)
    {


        $validator->after(function ($validator) {

            // Count how many verification types are selected
            $selectedCount = collect([
                $this->input('verification_typeotp'),
                $this->input('verification_typesignature'),
                $this->input('verification_typenone'),
                $this->input('verification_typedocument'),
                $this->input('verification_type'),

            ])->filter(function ($item) {
                return $item === true;
            })->count();
            if ($this->input('verification_typesignature') === null) {
                $skip = true;
            } else {

                $skip = false;
            }

            // If not exactly one is selected, add an error
            // if ($selectedCount < 1) {
            //     if($skip === false){

            //         $validator->errors()->add('verification_type', 'You must select exactly one verification type.');
            //     }
            // }
        });
    }
    /**
     * Get the custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'driver_signature.required' => 'The Driver Signature is Required!',
            'category_id.sometimes' => 'The category is optional.',
            'service_name.string' => 'The service name must be a string.',
            'fixed_fare.numeric' => 'The fixed fare must be a number.',
            'night_surcharge_start.date_format' => 'The night surcharge start time must be in the format HH:MM:SS.',
            'night_surcharge_stop.date_format' => 'The night surcharge stop time must be in the format HH:MM:SS.',
            'documents.*.document_need_for.required' => 'Please select an option for "Document Need For".',
            // 'verification_type.sometimes' => 'The Verfication Type is Required!',
        ];
    }
}
