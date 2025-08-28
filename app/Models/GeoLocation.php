<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class GeoLocation extends Model implements Auditable
{
    use AuditableTrait;
    protected $fillable = [
        'location_name',
        'address',
        'geo_fence',
        'latitude',
        'longitude',
        'status',
        'created_by'
    ];


    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    // public function getResourceUrlAttribute()
    // {
    //     return url('/admin/driver/'.$this->driver_id.'/geo-locations/'.$this->getKey());
    // }
    public function getResourceUrlAttribute()
    {
        return url('/admin/geo-locations/'.$this->getKey());
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
