<?php

namespace App\Http\Requests\Admin\Route;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use DB;
class UpdateRoute_old extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.route.edit', $this->route);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
{
    $adminId = auth()->guard('admin')->user()->id;

    // Get the current route's parameter (e.g., the route ID)
    $currentRouteId = $this->route('route'); // Replace 'route' with your actual parameter name
    $currentRoute = DB::table('route')->where('id', $currentRouteId)->first();

    // Handle the case where $currentRoute is null (e.g., for a create operation)
    $currentAssistantId = $currentRoute->assistant_id ?? null;

    if ($adminId == 1) {
        return [
            'name' => ['sometimes', 'string'],
            'driver_id' => ['sometimes', 'integer'],
            'vehicle_id' => ['nullable', 'integer'],
            'pincode' => ['sometimes', 'integer'],
            'description' => ['nullable', 'string'],
            // 'assistant_id' => [
            //     'nullable',
            //     'integer',
            //     'different:driver_id',
            //     Rule::unique('route', 'assistant_id')
            //         ->where(function ($query) {
            //             return $query->whereNotNull('assistant_id')->whereNull('deleted_at');
            //         })->ignore($currentRouteId), // Ignore the current route if updating
            //     function ($attribute, $value, $fail) use ($currentRouteId) {
            //         $assistant = DB::table('route')
            //             ->where('assistant_id', $value)
            //             ->where('id', '!=', $currentRouteId)
            //             ->whereNull('deleted_at')
            //             ->first();

            //         if ($assistant) {
            //             $fail('This assistant is already assigned to another route.');
            //         }
            //     },
            // ],
            // 'status' => ['nullable', 'boolean'],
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
        if ($this->has('assistant_id') && $this->assistant_id != $currentAssistantId) {
            $rules['assistant_id'] = [
                'nullable',
                'integer',
                'different:driver_id',
                Rule::unique('route', 'assistant_id')
                    ->where(fn($query) => $query->whereNotNull('assistant_id')->whereNull('deleted_at'))
                    ->ignore($currentRouteId),
                function ($attribute, $value, $fail) use ($currentRouteId) {
                    $assistant = DB::table('route')
                        ->where('assistant_id', $value)
                        ->where('id', '!=', $currentRouteId)
                        ->whereNull('deleted_at')
                        ->first();
    
                    if ($assistant) {
                        $fail('This assistant is already assigned to another route.');
                    }
                },
            ];
        }
    } else {
        return [
            'name' => ['sometimes', 'string'],
            'driver_id' => ['sometimes', 'integer'],
            'vehicle_id' => ['nullable', 'integer'],
            'provider_id' => ['sometimes', 'integer'],
            'pincode' => ['sometimes', 'integer'],
            'description' => ['nullable', 'string'],
            // 'assistant_id' => [
            //     'nullable',
            //     'integer',
            //     'different:driver_id',
            //     Rule::unique('route', 'assistant_id')
            //         ->where(function ($query) {
            //             return $query->whereNotNull('assistant_id')->whereNull('deleted_at');
            //         })->ignore($currentRouteId),
            //     function ($attribute, $value, $fail) use ($currentRouteId) {
            //         $assistant = DB::table('route')
            //             ->where('assistant_id', $value)
            //             ->where('id', '!=', $currentRouteId)
            //             ->whereNull('deleted_at')
            //             ->first();

            //         if ($assistant) {
            //             $fail('This assistant is already assigned to another route.');
            //         }
            //     },
            // ],
            // 'status' => ['nullable', 'boolean'],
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
        if ($this->has('assistant_id') && $this->assistant_id != $currentAssistantId) {
            $rules['assistant_id'] = [
                'nullable',
                'integer',
                'different:driver_id',
                Rule::unique('route', 'assistant_id')
                    ->where(fn($query) => $query->whereNotNull('assistant_id')->whereNull('deleted_at'))
                    ->ignore($currentRouteId),
                function ($attribute, $value, $fail) use ($currentRouteId) {
                    $assistant = DB::table('route')
                        ->where('assistant_id', $value)
                        ->where('id', '!=', $currentRouteId)
                        ->whereNull('deleted_at')
                        ->first();
    
                    if ($assistant) {
                        $fail('This assistant is already assigned to another route.');
                    }
                },
            ];
        }
    }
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

    public function messages(): array
    {
        return [
            'name.required'=> 'The Name is required.',
            'driver_id.required' => 'The driver ID is required.',
            'driver_id.integer' => 'The driver ID must be an integer.',
            'vehicle_id.required' => 'The vehicle ID is required',
            'vehicle_id.integer' => 'The vehicle ID must be an integer.',
            'provider_id.required' => 'The provider ID is required.',
            'provider_id.integer' => 'The provider ID must be an integer.',
            'pincode.required' => 'The pincode is required.',
            'pincode.integer' => 'The pincode must be an integer.',
            'pincode.unique' => 'The pincode has already been taken. Please choose a different one.',
            'assistant_id.unique' => 'This assistant is already assigned to another route.',
            'assistant_id.different' => __('Driver and Assistant cannot be the same.')
        ];
    }
}
