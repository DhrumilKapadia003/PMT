<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

// class DriverLocation extends Model implements Auditable
class DriverLocation extends Model
{
    // use AuditableTrait;
    protected $table = 'driver_location';

    protected $fillable = [
        'current_latitude',
        'current_longitude',
        'driver_id',
        'assistant_id'
    ];

    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/driver-locations/'.$this->getKey());
    }

    public function driver(){
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    // public function transformAudit(array $data): array
    // {
    //     if (auth()->guard('admin')->check()) {
    //         $data['user_id'] = auth()->guard('admin')->user()->id;
    //     }

    //     return $data;
    // }

}
