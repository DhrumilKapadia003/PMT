<?php

namespace App\Http\Requests\Admin\Service;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class StoreService extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.service.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'category_id' => ['required'],
            'service_name' => ['required', 'string'],
            'service_name_french' => ['nullable', 'string'],
            'service_name_spanish' => ['nullable', 'string'],
            'service_name_swati' => ['nullable', 'string'],
            'fixed_fare' => ['nullable', 'numeric'],
            'base_fare' => ['nullable', 'numeric'],
            'visit_fare' => ['nullable', 'numeric'],
            'price_per_hour' => ['nullable', 'numeric'],
            'price_per_km' => ['nullable', 'numeric'],
            'price_per_min' => ['nullable', 'numeric'],
            'user_cancellation_charge' => ['nullable', 'numeric'],
            'user_cancellation_time' => ['nullable', 'integer'],
            'admin_commission' => ['nullable', 'numeric'],
            'surge_price' => ['nullable', 'integer'],
            'start_time' => ['nullable', 'string'],
            'end_time' => ['nullable', 'string'],
            'surge_type' => ['nullable', 'string'],
            'surge_value' => ['nullable', 'integer'],
            'amount_type' => ['nullable'],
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
            'status' => ['required', 'boolean'],
            'has_level' => ['nullable', 'integer'],
            'Level_entry' => ['nullable', 'integer'],
            'created_by' => ['nullable'],
            'verification_type' => ['nullable'],
            // 'verification_type' => ['required', 'array', 'min:1'], // Ensure at least one option is selected
            // 'verification_type.*' => ['in:otp,signature,none,document'],
            'verification_typeotp' => ['nullable', 'boolean'],
            'verification_typesignature' => ['nullable', 'boolean'],
            'verification_typenone' => ['nullable', 'boolean'],
            'verification_typedocument' => ['nullable', 'boolean'],
            'otp' => ['nullable'],
            'driver_signature' => ['nullable'],
            'documents' => 'nullable|array',
            'documents.*.document_id' => 'required|integer|exists:driver_documents,id',
            'documents.*.document_need_for' => 'required|string|in:driver,assistance,both,none',
        ];
    }


    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Debugging statement
            \Log::info('Verification type inputs: ', [
                'otp' => $this->input('verification_typeotp'),
                'signature' => $this->input('verification_typesignature'),
                'none' => $this->input('verification_typenone'),
                'document' => $this->input('verification_typedocument'),
            ]);

            // Count how many verification types are selected
            $selectedCount = collect([
                $this->input('verification_typeotp'),
                $this->input('verification_typesignature'),
                $this->input('verification_typenone'),
                $this->input('verification_typedocument'),
            ])->filter(function ($item) {
                return $item === true; // Only count the selected (true) options
            })->count();

            // dd($selectedCount);

            // If more or less than one is selected, add an error
            // if ($selectedCount < 1) {
            //     $validator->errors()->add('verification_type', 'You must select exactly one verification type.');
            // }
        });
    }



    /**
     * Modify input data
     *
     * @return array
     */
    // public function getSanitized(): array
    // {
    //     $sanitized = $this->validated();

    //     //Add your code for manipulation with request data here

    //     return $sanitized;
    // }

    public function getSanitized(): array
    {
        $sanitized = $this->validated();

        // Ensure boolean inputs are set
        $sanitized['verification_typeotp'] = $this->input('verification_typeotp') == 1;
        $sanitized['verification_typesignature'] = $this->input('verification_typesignature') == 1;
        $sanitized['verification_typenone'] = $this->input('verification_typenone') == 1;
        $sanitized['verification_typedocument'] = $this->input('verification_typedocument') == 1;

        return $sanitized;
    }


    /**
     * Get custom messages for validator errors.
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'category_id.required' => 'The category field is required.',
            'service_name.required' => 'The service name field is required.',
            'service_name.string' => 'The service name must be a string.',
            'fixed_fare.numeric' => 'The fixed fare must be a number.',
            'base_fare.numeric' => 'The base fare must be a number.',
            'visit_fare.numeric' => 'The visit fare must be a number.',
            'price_per_hour.numeric' => 'The price per hour must be a number.',
            'price_per_km.numeric' => 'The price per kilometer must be a number.',
            'price_per_min.numeric' => 'The price per minute must be a number.',
            'user_cancellation_charge.numeric' => 'The user cancellation charge must be a number.',
            'user_cancellation_time.integer' => 'The user cancellation time must be an integer.',
            'admin_commission.numeric' => 'The admin commission must be a number.',
            'surge_price.integer' => 'The surge price must be an integer.',
            'start_time.string' => 'The start time must be a string.',
            'end_time.string' => 'The end time must be a string.',
            'surge_type.string' => 'The surge type must be a string.',
            'surge_value.integer' => 'The surge value must be an integer.',
            'night_surcharge.numeric' => 'The night surcharge must be a number.',
            'night_surcharge_start.date_format' => 'The night surcharge start time must be in the format HH:MM:SS.',
            'night_surcharge_stop.date_format' => 'The night surcharge stop time must be in the format HH:MM:SS.',
            'night_surchare_rate.numeric' => 'The night surcharge rate must be a number.',
            'peektime_surcharge.boolean' => 'The peektime surcharge must be a boolean.',
            'status.required' => 'The status field is required.',
            'status.boolean' => 'The status must be true or false.',
            'has_level.integer' => 'The level must be an integer.',
            'Level_entry.integer' => 'The level entry must be an integer.',
            // 'verification_type.required' => 'The Verfication Type is Required!',
            'verification_typeotp.required_without_all' => 'You must select at least one verification type.',
            'verification_typesignature.required_without_all' => 'You must select at least one verification type.',
            'verification_typenone.required_without_all' => 'You must select at least one verification type.',
            'verification_typedocument.required_without_all' => 'You must select at least one verification type.',
            'documents.*.document_need_for.required' => 'Please select an option for "Document Need For".',
        ];
    }
}
