<?php

namespace App\Http\Requests\Admin\ProfileSetting;

use Brackets\Translatable\TranslatableFormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class StoreProfileSetting extends TranslatableFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.profile-setting.create');
    }

    /**
     * Get the validation rules that apply to the requests untranslatable fields.
     *
     * @return array
     */
    public function untranslatableRules(): array
    {
        return [
            'provider_id' => ['nullable', 'integer'],
            'vendor_id' => ['nullable', 'integer'],
            'provider_name' => ['nullable', 'string'],
            'primary_phone_number' => ['nullable'],
            'secondary_phone_number' => ['nullable'],
            'primary_voice_number' => ['nullable'], // Optional
            'secondary_voice_number' => ['nullable'], // Optional
            'primary_email_address' => ['nullable', 'string', 'email'],
            'secondary_email_address' => ['nullable', 'string', 'email'],
            'fax_number' => ['nullable', 'integer'],
            'medicaid_id' => ['nullable', 'string'],
            'tax_id' => ['nullable', 'string'],
            'npi_number' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'payment_method' => 'sometimes|array',
            'currency_format' => ['nullable', 'string'],
            'tax_rate' => ['nullable', 'string'],
            'billing_address' => ['nullable', 'string'],
            'language' => ['nullable', 'string'],
            'date_format' => ['nullable', 'string'],
            'time_format' => ['nullable', 'string'],
            'time_zone' => ['nullable', 'string'],
            'zipcode' => ['nullable', 'string'],
            'day' => ['nullable', 'string'],
            'start_time' => ['nullable', 'string'],
            'end_time' => ['nullable', 'string'],
            'business_type' => ['nullable'],
        ];
    }

    /**
     * Custom validation messages
     *
     * @return array
     */
    public function messages(): array
    {
        return [
            'primary_phone_number.digits' => 'Please enter a valid phone number.',
            'secondary_phone_number.digits' => 'Please enter a valid phone number.',
            'primary_phone_number.integer' => 'The primary phone number must be a valid number.',
            'secondary_phone_number.integer' => 'The secondary phone number must be a valid number.',
            // 'provider_name.alpha' => 'Provider name can only contain alphabetic characters.',
            'primary_email_address.email' => 'Please enter a valid primary email address.',
            'secondary_email_address.email' => 'Please enter a valid secondary email address.',
            'primary_voice_number.integer' => 'Primary voice number must be a valid number.',
            'secondary_voice_number.integer' => 'Secondary voice number must be a valid number.',
            'secondary_phone_number.different' => 'Please enter a different phone number for secondary phone number.',
            'secondary_email_address.different' => 'Please enter a different email address for secondary email.',
            'secondary_voice_number.different' => 'Please enter a different voice number for secondary voice number.',
        ];
    }

    /**
     * Get the validation rules that apply to the requests translatable fields.
     *
     * @return array
     */
    public function translatableRules($locale): array
    {
        return [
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

        // Check if payment_method is set and is an array
        if (isset($sanitized['payment_method']) && is_array($sanitized['payment_method'])) {
            // Set to null if the array is empty
            $sanitized['payment_method'] = count($sanitized['payment_method']) > 0
                ? implode(',', $sanitized['payment_method'])
                : null;
        } else {
            // Ensure payment_method is null if not set at all
            $sanitized['payment_method'] = null;
        }

        // Ensure that voice numbers are integers or null
        if ($this->primary_voice_number !== null) {
            $sanitized['primary_voice_number'] = (int) $this->primary_voice_number;
        }
        if ($this->secondary_voice_number !== null) {
            $sanitized['secondary_voice_number'] = (int) $this->secondary_voice_number;
        }

        // Sanitize other fields as needed
        if (isset($sanitized['business_type']) && is_array($sanitized['business_type'])) {
            $sanitized['business_type'] = implode(',', $sanitized['business_type']);
        }

        return $sanitized;
    }


    /**
     * Custom validation logic after the basic validation
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Check if primary and secondary phone numbers are the same
            if ($this->primary_phone_number === $this->secondary_phone_number) {
                $validator->errors()->add('secondary_phone_number', 'Please enter a different phone number for secondary phone number.');
            }

            // Check if primary and secondary emails are the same
            if ($this->primary_email_address === $this->secondary_email_address) {
                $validator->errors()->add('secondary_email_address', 'Please enter a different email address for secondary email.');
            }

            // Check if primary and secondary voice numbers are the same, but account for null values
            if (!is_null($this->primary_voice_number) && !is_null($this->secondary_voice_number) && $this->primary_voice_number === $this->secondary_voice_number) {
                $validator->errors()->add('secondary_voice_number', 'Please enter a different voice number for secondary voice number.');
            }
        });
    }
}
