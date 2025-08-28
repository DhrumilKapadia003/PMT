<?php

namespace App\Http\Requests\Admin\Route;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use DB;

class UpdateRoute extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('admin.route.edit', $this->route);
    }

    public function rules(): array
    {
        $adminId = auth()->guard('admin')->user()->id;
        $currentRouteId = $this->route('route');
        $currentRoute = DB::table('route')->where('id', $currentRouteId->id)->first();
        $currentAssistantId = $currentRoute->assistant_id ?? null;
        

        // Base rules for both admin and non-admin
        $rules = [
            'name' => ['sometimes', 'string'],
            'driver_id' => ['sometimes', 'integer'],
            'vehicle_id' => ['nullable', 'integer'],
            'pincode' => ['sometimes', 'integer'],
            'description' => ['nullable', 'string'],
            'status' => [
                'nullable',
                'boolean',
                function ($attribute, $value, $fail) {
                    if ($this->route->is_archive == 1) {
                        $fail('Cannot change status for an archived Route.');
                    }
                }
            ],
            'created_by' => ['nullable', 'integer'],
        ];

        // Add provider_id rule only for non-admin
        if ($adminId !== 1) {
            $rules['provider_id'] = ['sometimes', 'integer'];
        }

        // Only validate assistant_id if changed
        if ($this->has('assistant_id') && $this->assistant_id != $currentAssistantId) {
            $rules['assistant_id'] = [
                'nullable',
                'integer',
                'different:driver_id',
                Rule::unique('route', 'assistant_id')
                    ->where(fn($query) => $query->whereNotNull('assistant_id')->whereNull('deleted_at')->where('is_archive', 0))
                    ->ignore($currentRouteId),
                function ($attribute, $value, $fail) use ($currentRouteId) {
                    $assistant = DB::table('route')
                        ->where('assistant_id', $value)
                        ->where('id', '!=', $currentRouteId)
                        ->whereNull('deleted_at')
                        ->where('is_archive', 0)
                        ->first();


                    if ($assistant) {
                        $fail('This assistant is already assigned to another route.');
                    }
                },
            ];
        }

        return $rules;
    }

    public function getSanitized(): array
    {
        return $this->validated();
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The Name is required.',
            'driver_id.required' => 'The driver ID is required.',
            'driver_id.integer' => 'The driver ID must be an integer.',
            'vehicle_id.required' => 'The vehicle ID is required.',
            'vehicle_id.integer' => 'The vehicle ID must be an integer.',
            'provider_id.required' => 'The provider ID is required.',
            'provider_id.integer' => 'The provider ID must be an integer.',
            'pincode.required' => 'The pincode is required.',
            'pincode.integer' => 'The pincode must be an integer.',
            'pincode.unique' => 'The pincode has already been taken. Please choose a different one.',
            'assistant_id.unique' => 'This assistant is already assigned to another route.',
            'assistant_id.different' => __('Driver and Assistant cannot be the same.'),
        ];
    }
}
