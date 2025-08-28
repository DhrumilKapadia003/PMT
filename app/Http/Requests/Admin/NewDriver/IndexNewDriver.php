<?php

namespace App\Http\Requests\Admin\NewDriver;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class IndexNewDriver extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.new-driver.index');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'orderBy' => 'in:id,employee_type,first_name,last_name,middle_name,business_name,main_line_phone,business_tdlr,business_ein,hear_about_tug,request_territory,dispatch_system,year_business,social_id,social_type,email,country_code,phone_number,birth_date,gender,driver_certificate,phone_verified,email_verified,service_ids,availble_slots,city,state_id,country_id,postal_code,device_type,language,currency,wallet_balance,last_seen,login_status,payment_email,account_holder_name,bank_name,bank_location,bank_code,bank_account_number,status,check_all,bank_state_id,referral_code,invite_code,salt,otp,ssn,age,driver_pin,license_number,expiry_date,payroll_number,contract_start_date,contract_end_date,working_hours,salary,service_id,is_service_kids,salary_type,special_assistant_id,provider_id,created_by,role_id,is_driver_online,latitude,longitude,is_on_special_assistance,is_created_from,special_assistant_ids,geo_location_id,assistant_pin,is_job_applicant|nullable',
            'orderDirection' => 'in:asc,desc|nullable',
            'search' => 'string|nullable',
            'page' => 'integer|nullable',
            'per_page' => 'integer|nullable',

        ];
    }
}
