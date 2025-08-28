<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class SpecialAssistance extends Model implements Auditable
{
    use SoftDeletes;
    use AuditableTrait;

    protected $table = 'special_assistance';

    protected $fillable = [
        'name',
        'status',
        'created_by',
        'price_type',
        'price',
        'base_price',
        'visit_price',
        'price_per_mile',
        'service_id',
        'service_ids',
        'document_need_for',
        'document_name',
    ];

    protected static $price_type = [1 => 'Fixed', 2 => 'Time & Distance', 3 => 'Range wise'];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',

    ];

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/special-assistances/' . $this->getKey());
    }

    public static function getPriceTypes()
    {
        return self::$price_type;
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }
    public function multiServices()
    {
        return $this->belongsToMany(Service::class, 'service_special_assistance', 'special_assistance_id', 'service_id')
            ->withTimestamps();
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
