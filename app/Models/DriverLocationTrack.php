<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DriverLocationTrack extends Model
{
    use HasFactory;
    protected $fillable = ['driver_id', 'job_id', 'track_data','is_pluggable'];

    protected $casts = [
        'track_data' => 'array',
    ];
}