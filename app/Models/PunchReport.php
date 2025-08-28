<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class PunchReport extends Model implements Auditable
{
    use HasFactory;
    use AuditableTrait;
    protected $table= 'punch_report';
    protected $fillable = ['id','driver_id', 'punch_in', 'punch_out'];
    protected $casts = [
        'punch_in' => 'datetime',
        'punch_out' => 'datetime',
    ];

    protected $dates = [
        'created_at',
        'updated_at',
    ];

    protected $appends = ['resource_url'];

    // Relationship with the Driver model
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
    public function getPunchInAttribute($value)
    {
        if (empty($value)) {
            return ''; // Return empty string or null if punch_in is empty
        }
        return Carbon::parse($value)->format('n/j/Y, g:i:s A');
    }

    // Accessor for punch_out
    public function getPunchOutAttribute($value)
    {
        if (empty($value)) {
            return ''; // Return empty string or null if punch_out is empty
        }
        return Carbon::parse($value)->format('n/j/Y, g:i:s A');
    }


    public function getResourceUrlAttribute()
    {
        return url('/admin/drivers/'.$this->driver_id.'/punch-reports/'.$this->getKey());
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
