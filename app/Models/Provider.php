<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Brackets\Media\HasMedia\ProcessMediaTrait;
use Brackets\Media\HasMedia\AutoProcessMediaTrait;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Brackets\Media\HasMedia\HasMediaCollectionsTrait;
use Brackets\Media\HasMedia\HasMediaThumbsTrait;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Provider extends Model implements Auditable
{
    use AuditableTrait;
    protected $table = 'provider';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'vendor_id',
        'admin_id',
        'country_code',
    ];


    protected $dates = [];
    public $timestamps = false;

    protected $appends = ['resource_url', 'add_company', 'view', 'details'];
    // protected $appends = ['resource_url','add_company','view','image_urls'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/providers/' . $this->getKey());
    }



    public function getAddCompanyAttribute()
    {
        return url('/admin/companies/' . $this->getKey() . '/add/create');
    }

    public function getViewAttribute()
    {
        return url('/admin/providers/' . $this->getKey() . '/show');
    }

    public function getDetailsAttribute()
    {
        return url('/admin/providers/' . $this->getKey() . '/details');
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class, 'driver_id');
    }

    public function assistant()
    {
        return $this->belongsTo(Assistant::class, 'assistant_id');
    }

    public function vendorId()
    {
        return $this->belongsTo(Vendor::class, 'vendor_id');
    }

    public function routes()
    {
        return $this->hasMany(Route::class, 'provider_id');
    }

    public function vendorSetPricing()
    {
        return $this->hasMany(VendorSetPricing::class);
    }

    public function profileSettings()
    {
        return $this->hasOne(ProfileSetting::class, 'admin_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
