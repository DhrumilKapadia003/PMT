<?php

namespace App\Http\Requests\Admin\JobLocation;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdateJobLocation extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.job-location.edit', $this->jobLocation);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'job_id' => ['nullable', 'string'],
            'pickup_address' => ['nullable', 'string'],
            'drop_address' => ['nullable', 'string'],
            'pickup_lat'=> ['nullable', 'string'],
            'pickup_long'=> ['nullable', 'string'],
            'drop_lat'=> ['nullable', 'string'],
            'drop_long'=> ['nullable', 'string']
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
