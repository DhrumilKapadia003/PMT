<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Company extends Model implements Auditable
{

    use AuditableTrait;
    protected $fillable = [
        'vendor_id',
        'provider_id',
        'address_for_the_business',
        'address_line_2',
        'phone_number',
        'vendor_account_manager',
        'email_address',
        'fax_number',
        'state_of_operation',
        'provider_type',
        'provider_status',
        'RSD_solution',
        'api_trip_integration',
        'business_type',
        'minority_owned',
        'woman_owned',
        'disadvantage_owned',
        'veteran_owned',
        'phone_numbers',
        'email',
        'npi_number',
        'medicaid_number',
        'tax_id',
        'status',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/companies/'.$this->provider_id .'/add/'. $this->getKey());

    }

    /* ************************ RELATIONSHIPS ************************* */

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class, 'provider_id');
    }
    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
