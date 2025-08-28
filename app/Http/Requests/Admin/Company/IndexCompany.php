<?php

namespace App\Http\Requests\Admin\Company;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class IndexCompany extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Gate::allows('admin.company.index');
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules(): array
    {
        return [
            'orderBy' => 'in:id,vendor_id,provider_id,address_for_the_business,address_line_2,phone_number,vendor_account_manager,email_address,fax_number,state_of_operation,provider_type,provider_status,RSD_solution,api_trip_integration,business_type,minority_owned,woman_owned,disadvantage_owned,veteran_owned,phone_numbers,email,npi_number,medicaid_number,tax_id,status|nullable',
            'orderDirection' => 'in:asc,desc|nullable',
            'search' => 'string|nullable',
            'page' => 'integer|nullable',
            'per_page' => 'integer|nullable',

        ];
    }
}
