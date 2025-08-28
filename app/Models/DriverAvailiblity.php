<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class DriverAvailiblity extends Model implements Auditable
{
    use AuditableTrait;
    use SoftDeletes;
    protected $table = 'driver_availiblity';

    protected $fillable = [
        'driver_id',
        'days',
        'start_time',
        'end_time',
        'created_by',
        'from_day',
        'to_day'
    ];

    protected static $days = [0 => 'Sunday',1 => 'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday'];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    protected $appends = ['resource_url','day_name','formatted_start_time','formatted_end_time'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/driver/'.$this->driver_id.'/driver-availiblities/'.$this->getKey());
    }

    public static function getdays(){
        return self::$days;
    }
    public function getFormattedStartTimeAttribute()
    {
        return $this->start_time ? Carbon::parse($this->start_time)->format('n/j/Y, g:i:s A') : null;
    }
    public function getFormattedEndTimeAttribute()
    {
        return $this->end_time ? Carbon::parse($this->end_time)->format('n/j/Y, g:i:s A') : null;
    }
    public function getDayNameAttribute()
    {
        return self::$days[$this->days] ?? 'Unknown';
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class,'driver_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }

}
