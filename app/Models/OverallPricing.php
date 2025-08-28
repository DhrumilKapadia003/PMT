<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class OverallPricing extends Model implements Auditable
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

    ];


    protected $dates = [
        'created_at',
        'updated_at',
    ];
    public $timestamps = false;

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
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
}
