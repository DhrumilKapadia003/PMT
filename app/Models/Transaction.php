<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Transaction extends Model implements Auditable
{
    use AuditableTrait;
    protected $fillable = [
        'transaction_token',
        'customer_id',
        'driver_id',
        'transaction_type',
        'transaction_date',
        'transaction_amount',
        'transaction_mode',
        'card_number',
        'transaction_notes',
        'transaction_notes_ar',
        'strip_response',
        'transaction_status',
        'assistant_id'
    ];


    protected $dates = [
        'transaction_date',
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/transactions/' . $this->getKey());
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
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
        return $this->belongsTo(Driver::class, 'driver_id');
    }
}
