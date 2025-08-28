<?php

namespace App\Http\Requests\Admin\Job;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use App\Rules\CheckDriverAvailability;

class UpdateJob extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.job.edit', $this->job);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        $user = auth()->guard('admin')->user();

        $modelhaspermission=DB::table('model_has_roles')->where('model_id',$user->id)->first();

        $role=DB::table('roles')->where('id',$modelhaspermission->role_id)->where('name','Provider')->first();

        return [
            'job_number' => ['nullable', 'string'],
            'job_date' => ['sometimes'],
            'surge_status' => ['nullable', 'integer'],
            'surge_value' => ['nullable', 'numeric'],
            'surge_type' => ['nullable', 'string'],
            'customer_id' => ['sometimes', 'array'],
            'service_id' => ['sometimes', 'array'],
            'customer_location' => ['nullable', 'string'],
            'customer_lat' => ['nullable'],
            'customer_lon' => ['nullable'],
            'notes' => ['nullable'],
            'category_id' => ['sometimes', 'array'],
            'paid_id' => ['nullable'],
            'city_latitude' => ['nullable'],
            'city_longitude' => ['nullable'],
            'city' => ['nullable'],
            'paid_status' => ['nullable', 'integer'],
            'request_status' => ['nullable', 'string'],
            'request_type' => ['nullable', 'integer'],
            'contact_name' => ['nullable', 'string'],
            'contact_email' => ['nullable', 'string'],
            'contact_phone_number' => ['nullable', 'string'],
            'est_amount' => ['nullable', 'string'],
            'est_distance' => ['nullable', 'string'],
            'est_duration' => ['nullable', 'string'],
            'est_amount_driver' => ['nullable', 'string'],
            'car_brand' => ['nullable', 'string'],
            'car_damage' => ['nullable', 'string'],
            'comments_notes' => ['nullable', 'string'],
            'location_details' => ['nullable', 'string'],
            'vehicle_id' => ['nullable', 'integer'],
            'location_type' => ['nullable', 'string'],
            'drop_lat' => ['nullable', 'numeric'],
            'drop_lon' => ['nullable', 'numeric'],
            'drop_location' => ['nullable', 'string'],
            'request_date' => ['nullable', 'string'],
            'request_time' => ['nullable', 'string'],
            'accept_time' => ['nullable', 'string'],
            'start_time' => ['nullable', 'string'],
            'reach_time' => ['nullable', 'string'],
            'service_start_time' => ['nullable', 'string'],
            'service_end_time' => ['nullable', 'string'],
            'service_status' => ['nullable', 'integer'],
            'cancel_service_status' => ['nullable', 'integer'],
            'driver_id' => ['nullable', 'integer'],
            'total_distance' => ['nullable'],
            'total_amount' => ['nullable'],
            'unit_price' => ['nullable', 'integer'],
            'level_type' => ['nullable', 'integer'],
            'main_level_amount' => ['nullable', 'numeric'],
            'sub_level_amount' => ['nullable', 'numeric'],
            'visit_fare' => ['nullable', 'numeric'],
            'price_per_km' => ['nullable', 'integer'],
            'site_commission' => ['nullable', 'numeric'],
            'extra_charge' => ['nullable', 'numeric'],
            'misc_charge' => ['nullable', 'numeric'],
            'driver_discount' => ['nullable', 'numeric'],
            'distance_rate' => ['nullable', 'numeric'],
            'cancel_reason' => ['nullable', 'string'],
            'current_satus' => ['nullable', 'integer'],
            'cancel_job_satus' => ['nullable', 'integer'],
            'payment_satus' => ['nullable', 'integer'],
            'currency' => ['nullable', 'string'],
            'card_number' => ['nullable', 'string'],
            'payment_type' => ['nullable', 'string'],
            'balance_amount' => ['nullable', 'numeric'],
            'strip_name' => ['nullable', 'string'],
            'strip_id' => ['nullable', 'string'],
            'stripe_token' => ['nullable', 'string'],
            'language' => ['nullable', 'string'],
            'provider_ids' => $role ? ['nullable'] : ['required', 'array'],
            'sub_service' => ['nullable', 'string'],
            'sub_service_ar' => ['nullable', 'string'],
            'bank_state_id' => ['nullable', 'string'],
            'status' => ['nullable', 'integer'],
            'customer_signature' => ['nullable', 'string'],
            'coupon_id' => ['nullable', 'integer'],
            'promo_discount' => ['nullable', 'numeric'],
            'admin_cash' => ['nullable', 'integer'],
            'special_instruction' => ['nullable', 'string'],
            'cancellation_amount' => ['nullable', 'numeric'],
            'cancellation_percentage' => ['nullable', 'numeric'],
            'refund_status' => ['nullable', 'integer'],
            'additional_amount' => ['nullable', 'numeric'],
            'mark_paid' => ['nullable', 'boolean'],
            'price' => ['nullable'],
            'is_it_subscription' => ['nullable', 'boolean'],
            'start_date_time'=>['nullable'],
            'end_date_time'=>['nullable'],
            'vendor_id' => ['nullable'],
            'priority'=> ['nullable', 'string'],
            'priority_time'=> ['nullable'],
            'requsted_pu_time'=> ['nullable'],
            'pickup_address'=> ['sometimes', 'string'],
            'special_assistant_id'=> ['nullable'],
            'route_id'=> ['nullable'],
            'is_payment_recieved'=>['nullable'],
            'total_ride_time'=>['nullable'],
            'ride_end_time'=>['nullable'],
            'ride_arrived_time'=>['nullable'],
            'ride_start_time'=>['nullable'],
            'scheduled_time' => ['nullable', 'string', new CheckDriverAvailability($this->input('scheduled_time'),$this->input('route_id'),$this->input('job_date'))],
            'subscription_scheduled_time' => ['nullable'],
            'description'=>['nullable'],
            'customer_address_checked' => ['nullable', 'boolean'],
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
            'job_date.required' => 'The job date is required.',
            'job_date.date' => 'The job date must be a valid date.',
            'customer_id.required' => 'The customer ID is required.',
            'customer_id.integer' => 'The customer ID must be an integer.',
            // 'provider_ids.required' => 'The Provider is required.',
            // 'provider_ids.integer' => 'The Providers must be an integer.',
            'service_id.required' => 'The service ID is required.',
            'service_id.integer' => 'The service ID must be an integer.',
            'category_id.required' => 'The category ID is required.',
            'category_id.integer' => 'The category ID must be an integer.',
            'vendor_id.required' => 'The vendor ID is required.',
            'vendor_id.integer' => 'The vendor ID must be an integer.',
            'pickup_address.required'=>'The Pickup Address is must be Required!',
            'drop_location.required' => 'At least one drop location is required.',
        ];
    }
}
