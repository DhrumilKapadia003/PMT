<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScanGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'driver_id',
        'scanned_at',
    ];

    public function scannedJobs()
    {
        return $this->hasMany(ScanPluggableJob::class, 'scan_group_id');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
