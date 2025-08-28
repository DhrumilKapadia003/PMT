<?php

namespace App\Http\Requests\Admin\Driver;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class IndexDriver extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.driver.index');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'orderBy' => 'in:id,employee_type,first_name,last_name,vendor_approve_id,vendor_reject_id,business_name,business_address,main_line_phone,business_tdlr,business_ein,agent_contact_info,year_business,electronic_signature,social_id,social_type,email,country_code,phone_number,birth_date,gender,driver_certificate,phone_verified,email_verified,address,city,state_id,country_id,postal_code,device_type,login_token,reset_pass_token,language,currency,wallet_balance,last_seen,login_status,payment_email,account_holder_name,bank_name,bank_location,bank_code,bank_account_number,status,general_status,bank_state_id,referral_code,invite_code,salt,otp,earnings,middle_name,ssn,age,driver_pin,license_number,expiry_date,payroll_number,contract_start_date,contract_end_date,working_hours,salary,service_id,is_service_kids,salary_type,special_assistant_id,provider_id,created_by,role_id,fcm_token,is_driver_online,latitude,longitude,is_on_special_assistance,is_created_from,special_assistant_ids,is_archive,excluded_driver_id,geo_location_id,assistant_pin,driver_wallet,is_job_applicant,avatar|nullable',
            'orderDirection' => 'in:asc,desc|nullable',
            'search' => 'string|nullable',
            'page' => 'integer|nullable',
            'per_page' => 'integer|nullable',

        ];
    }
}
