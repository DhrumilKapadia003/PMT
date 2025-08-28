<?php

namespace App\Http\Requests\Admin\PluggableJob;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class UpdatePluggableJob extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.pluggable-job.edit', $this->pluggableJob);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'customer_id' => ['nullable'],
            'pickup_address' => ['nullable'],
            'drop_address' => ['nullable'],
            'driver_id' => ['nullable'],
            'notes' => ['nullable'],
            'pickup_lat' => ['nullable'],
            'pickup_lon' => ['nullable'],
            'drop_lat' => ['nullable'],
            'drop_lon' => ['nullable'],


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
