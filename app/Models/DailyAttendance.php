<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class DailyAttendance extends Model implements Auditable
{
    use AuditableTrait;
    protected $table= 'punch_report';
    protected $fillable = ['id','driver_id', 'punch_in', 'punch_out'];
    protected $casts = [
        'punch_in' => 'datetime',
        'punch_out' => 'datetime',
    ];

    // Relationship with the Driver model
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }


    protected $dates = [

    ];
    // public $timestamps = false;

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/daily-attendances/'.$this->getKey());
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
