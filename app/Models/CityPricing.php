<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class CityPricing extends Model implements Auditable
{
    use SoftDeletes;
    use AuditableTrait;
    protected $table = 'city_pricing';

    protected $fillable = [
        'city_id',
        'service_id',
        'price',
        'created_by'
    ];


    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',

    ];

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/city/'.$this->city_id.'/city-pricings/'.$this->getKey());
    }

    public function city(){
        return $this->belongsTo(City::class, 'city_id');
    }

    public function service(){
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
