<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Route extends Model  implements Auditable
{
    use AuditableTrait;
    use SoftDeletes;
    protected $table = 'route';

    protected $fillable = [
        'name',
        'driver_id',
        'vehicle_id',
        'provider_id',
        'pincode',
        'description',
        'assistant_id',
        'status',
        'created_by',
        'city_id',
        'service_id',
        'price'
    ];

    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',

    ];

    protected $appends = ['resource_url', 'view'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/routes/' . $this->getKey());
    }

    public function getViewAttribute()
    {
        return url('/admin/routes/' . $this->getKey() . '/show');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function assistant()
    {
        return $this->belongsTo(Driver::class, 'assistant_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function provider()
    {
        return $this->belongsTo(Provider::class, 'provider_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
    //
    public function checkActiveJobs($id)
    {
        $activeJob = Job::where('route_id', $id)->where('status', '!=', 8)->exists();

        return response()->json(['active' => $activeJob]);
    }
}
