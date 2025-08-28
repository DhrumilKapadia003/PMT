<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;


class JobLocation extends Model implements Auditable
{
    use SoftDeletes;
    use AuditableTrait;
    protected $table = 'job_location';

    protected $fillable = [
        'job_id',
        'pickup_address',
        'drop_address',
        'pickup_lat',
        'pickup_long',
        'drop_lat',
        'drop_long'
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
        return url('/admin/job-locations/'.$this->getKey());
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
