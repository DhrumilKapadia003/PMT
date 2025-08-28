<?php

namespace App\Http\Requests\Admin\Service;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class IndexService extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.service.index');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'orderBy' => 'in:id,category_id,service_name,service_name_french,service_name_spanish,service_name_swati,service_image,fixed_fare,base_fare,visit_fare,price_per_hour,price_per_km,price_per_min,user_cancellation_charge,user_cancellation_time,admin_commission,surge_price,start_time,end_time,surge_type,surge_value,amount_type,night_surcharge,night_surcharge_start,night_surcharge_stop,night_surchare_rate,peektime_surcharge,monday_start_time,monday_stop_time,monday_surcharge,tuesday_start_time,tuesday_stop_time,tuesday_surcharge,wednesday_start_time,wednesday_stop_time,wednesday_surcharge,thursday_start_time,thursday_stop_time,thursday_surcharge,friday_start_time,friday_stop_time,friday_surcharge,saturday_start_time,saturday_stop_time,saturday_surcharge,sunday_start_time,sunday_stop_time,sunday_surcharge,status,has_level,Level_entry|nullable',
            'orderDirection' => 'in:asc,desc|nullable',
            'search' => 'string|nullable',
            'page' => 'integer|nullable',
            'per_page' => 'integer|nullable',

        ];
    }
}
