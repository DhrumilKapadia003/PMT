<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class VendorPricing extends Model implements Auditable
{
    use AuditableTrait;
    use SoftDeletes;
    protected $table = 'vendor_pricing';

    protected $fillable = [
        'vendor_id',
        'service_id',
        'price',

    ];


    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',

    ];

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/vendors/' . $this->vendor_id . '/vendor-pricings/' . $this->getKey());
    }


    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
