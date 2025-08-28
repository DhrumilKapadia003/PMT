<?php

namespace App\Http\Requests\Admin\Job;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class IndexJob extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.job.index');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'orderBy' => 'in:id,job_number,job_date,surge_status,surge_value,surge_type,customer_id,service_id,customer_location,customer_lat,customer_lon,category_id,paid_id,paid_status,request_status,request_type,contact_name,contact_email,contact_phone_number,est_amount,est_distance,est_duration,est_amount_driver,car_brand,car_damage,comments_notes,location_details,vehicle_id,location_type,drop_lat,drop_lon,request_date,request_time,accept_time,start_time,reach_time,service_start_time,service_end_time,service_status,cancel_service_status,driver_id,total_distance,total_amount,unit_price,level_type,main_level_amount,sub_level_amount,visit_fare,price_per_km,site_commission,extra_charge,misc_charge,driver_discount,distance_rate,current_satus,cancel_job_satus,payment_satus,currency,card_number,payment_type,balance_amount,strip_name,strip_id,language,provider_ids,sub_service,sub_service_ar,bank_state_id,status,coupon_id,promo_discount,admin_cash,cancellation_amount,cancellation_percentage,refund_status,additional_amount,mark_paid|nullable',
            'orderDirection' => 'in:asc,desc|nullable',
            'search' => 'string|nullable',
            'page' => 'integer|nullable',
            'per_page' => 'integer|nullable',

        ];
    }
}
