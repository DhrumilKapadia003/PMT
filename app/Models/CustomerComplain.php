<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerComplain extends Model
{
    use HasFactory;

    protected $table = "customer_complain";

    protected $fillable = [
        'complain',
        'customer_id',
        'driver_id',
        'job_id',
        'complain',

    ];

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }
}
