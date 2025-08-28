<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class CustomerFeedback extends Model implements Auditable
{
    use AuditableTrait;
    protected $table = 'customer_feedbacks';

    protected $fillable = [
        'from_id',
        'to_id',
        'job_id',
        'rating',
        'feedback',
        'status',
        'customer_id',
        'driver_id',
        'complain',

    ];


    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url', 'driver_name', 'customer_name'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/customer-feedbacks/'.$this->getKey());
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }

    public function driver()
{
    return $this->belongsTo(Driver::class, 'driver_id', 'id');
}

public function customer()
{
    return $this->belongsTo(Customer::class, 'customer_id', 'id');
}

// CustomerFeedback.php

public function getDriverNameAttribute()
{
    return $this->driver ? $this->driver->first_name : '';
}

public function getCustomerNameAttribute()
{
    return $this->customer ? $this->customer->first_name : '';
}


}
