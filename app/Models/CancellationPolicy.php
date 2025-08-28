<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;


class CancellationPolicy extends Model implements Auditable
{
    use AuditableTrait;
    protected $fillable = [
        'provider_id',
        'job_id',
        'type',
        'time_base_hour',
        'time_base_minutes',
        // 'time_base_minute',
        'fixed_amount_hour',
        'fixed_amount_minutes',
        'percentage_fee',
        'fixed_fee',
        'cancelled_by',
        'cancelled_by_id',
        'notes',
        'service_id',
        'vendor_id',

    ];


    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/cancellation-policies/'.$this->getKey());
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

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id'); // Vendor relationship
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id'); // Service relationship
    }

}
