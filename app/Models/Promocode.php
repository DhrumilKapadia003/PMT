<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Promocode extends Model implements Auditable
{
    use AuditableTrait;
    protected $fillable = [
        'coupon_code',
        'description',
        'discount',
        'discount_type',
        'validity',
        'activation_date',
        'expiry_date',
        'usage_limit',
        'status',

    ];


    protected $dates = [
        'activation_date',
        'expiry_date',
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/promocodes/'.$this->getKey());
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
