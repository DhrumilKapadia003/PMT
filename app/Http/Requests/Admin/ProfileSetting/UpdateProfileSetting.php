<?php

namespace App\Http\Requests\Admin\ProfileSetting;

use Brackets\Translatable\TranslatableFormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateProfileSetting extends TranslatableFormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.profile-setting.edit', $this->profileSetting);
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
            'provider_name' => ['sometimes', 'string'],
            'primary_phone_number' => ['sometimes', 'integer'],
            'secondary_phone_number' => ['nullable', 'integer'],
            'primary_voice_number' => ['nullable', 'integer'],
            'secondary_voice_number' => ['nullable', 'integer'],
            'primary_email_address' => ['sometimes', 'string'],
            'secondary_email_address' => ['nullable', 'string'],
            'fax_number' => ['nullable', 'integer'],
            'medicaid_id' => ['nullable', 'string'],
            'tax_id' => ['sometimes', 'string'],
            'npi_number' => ['sometimes', 'string'],
            'description' => ['nullable', 'string'],
            'logo' => ['nullable', 'string'],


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
            'business_type' => ['nullable'],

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