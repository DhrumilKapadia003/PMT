<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;


class AssistantAvailbility extends Model implements Auditable
{
    use SoftDeletes;
    use AuditableTrait;

    protected $table = 'assistant_availbility';

    protected $fillable = [
        'assistant_id',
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

    protected $appends = ['resource_url','day_name'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/assistant/'.$this->assistant_id.'/assistant-availbilities/'.$this->getKey());
    }

    public static function getdays(){
        return self::$days;
    }

    public function assistant()
    {
        return $this->belongsTo(Assistant::class,'assistant_id');
    }

    public function getDayNameAttribute()
    {
        return self::$days[$this->days] ?? 'Unknown';
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }

}
