<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class DriverFeedback extends Model implements Auditable
{
    use AuditableTrait;
    protected $table = 'driver_feedbacks';

    protected $fillable = [
        'from_id',
        'to_id',
        'job_id',
        'rating',
        'feedback',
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
        return url('/admin/driver-feedbacks/'.$this->getKey());
    }

    public function job(){
        return $this->belongsTo(Job::class,'job_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }

}
