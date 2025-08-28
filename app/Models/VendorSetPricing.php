<?php

namespace App\Models;

use Brackets\AdminAuth\Models\AdminUser;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class VendorSetPricing extends Model implements Auditable
{
    use AuditableTrait;
    protected $table = 'vendor_set_pricing';

    protected $fillable = [
        'provider_id',
        'vendor_id',
        'created_by',
        'city',
        'service_id',
        'price_type',
        'from',
        'to',
        'price',
        'base_price',
        'visit_price',
        'price_per_mile',
        'fixed_price',
        'status',
        'special_assistant_id',
        'latitude',
        'longitude',
        'special_assistant_charge',


    ];


    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url', 'admin_resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/vendor-set-pricings/' . $this->getKey());
    }
    public function getAdminResourceUrlAttribute()
    {
        return url('/admin/overall-pricings/' . $this->getKey());
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class);
    }

    // Relationship to Service
    public function service()
    {
        return $this->belongsTo(Service::class);
    }
    public function city()
    {
        return $this->belongsTo(City::class, 'city', 'id');
    }
    public function serviceNew()
    {
        return $this->belongsTo(Service::class, 'service_id', 'id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
    public function createdByUser()
    {
        return $this->belongsTo(AdminUser::class, 'created_by', 'id')->select(['id', 'first_name']);
    }
}
