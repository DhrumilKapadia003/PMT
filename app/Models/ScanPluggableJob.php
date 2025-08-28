<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScanPluggableJob extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'job_id',
        'scan_date',
        'scan_time',
        'scan_group_id',
    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function pluggableJob()
    {
        return $this->belongsTo(PluggableJob::class, 'job_id');
    }

    public function scanGroup()
    {
        return $this->belongsTo(ScanGroup::class, 'scan_group_id');
    }
}
