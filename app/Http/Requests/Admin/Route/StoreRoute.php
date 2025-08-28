<?php

namespace App\Http\Requests\Admin\Route;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use DB;

class StoreRoute extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.route.create');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    // public function rules(): array
    // {

    //     $adminId = auth()->guard('admin')->user()->id;

    //     $assistant=DB::table('route')->where('assistant_id',$this['assistant_id'])->first();

    //     $routeid=$assistant->id;
    //         return [
    //             'driver_id' => ['required', 'integer'],
    //             'vehicle_id' =>['required', 'integer'],
    //             // 'provider_id' => ['nullable'],
    //             'pincode' =>['required', 'integer'],
    //             'name'=>['required','string'],
    //             'description'=>['nullable','string'],
    //             // 'assistant_id'=>['nullable','integer'],
    //             'assistant_id' => [
    //                 'nullable',
    //                 'integer',
    //                 Rule::unique('route', 'assistant_id')->where(function ($query) use ($routeid) {
    //                     return $query->whereNotNull('assistant_id');
    //                 })->ignore($routeid),  // Ignore the current route ID if it's being updated
    //                 function ($attribute, $value, $fail) {
    //                     // Check if the assistant_id is already assigned to another route
    //                     $assistant = DB::table('route')
    //                         ->where('assistant_id', $value)
    //                         ->where('id', '==', $this->route('id')) // Exclude the current route if updating
    //                         ->first();

    //                     if ($assistant) {
    //                         $fail('This assistant is already assigned to another route.');
    //                     }
    //                 }
    //             ],
    //             'status'=>['nullable','boolean'],
    //             // 'pincode' =>['required', 'integer','unique:route,pincode']
    //             'created_by'=>['nullable','integer']
    //         ];

    // }

    public function rules(): array
    {
        $adminId = auth()->guard('admin')->user()->id;

        // Check if there is an assistant with the provided assistant_id
        $assistant = DB::table('route')->where('assistant_id', $this['assistant_id'])->whereNull('deleted_at')->first();

        // Initialize $routeid as null in case there is no result
        $routeid = null;

        if ($assistant) {
            // Only if an assistant was found, assign the route ID
            $routeid = $assistant->id;
        }else{
            $routeid = null;
        }

        return [
            'driver_id' => ['required', 'integer'],
            'vehicle_id' => ['nullable', 'integer'],
            'pincode' => ['nullable', 'integer'],
            'name' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'assistant_id' => [
                'nullable',
                'integer',
                'different:driver_id',
                Rule::unique('route', 'assistant_id')->where(function ($query) use ($routeid) {
                    return $query->whereNotNull('assistant_id')
                    ->whereNull('deleted_at')
                    ->where('is_archive', 0);
                })->ignore($routeid),  // Ignore the current route ID if it's being updated
                function ($attribute, $value, $fail) {
                    // Check if the assistant_id is already assigned to another route
                    $assistant = DB::table('route')
                        ->where('assistant_id', $value)
                        ->where('id', '!=', $this->route('id')) // Exclude the current route if updating
                        ->whereNull('deleted_at')
                        ->where('is_archive', 0)
                        ->first();

                    if ($assistant) {
                        $fail('This assistant is already assigned to another route.');
                    }
                }
            ],
            'status' => ['nullable', 'boolean'],
            'created_by' => ['nullable', 'integer'],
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
            'description.required' => 'The Description must be required.',
            'assistant_id.unique' => 'This assistant is already assigned to another route.',
            'assistant_id.different' => __('Driver and Assistant cannot be the same.')
        ];
    }
}
