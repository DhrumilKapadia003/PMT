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

class Vehicle extends Model implements HasMedia, Auditable
{
    use AuditableTrait;
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;

    protected $table = 'vehicle';

    protected $fillable = [
        'category_id',
        'name',
        'transport_capacity',
        'service_capacity',
        'status',
        'make',
        'model',
        'created_by',
        'license_plate_number',
        'license_expiry_date',
        'vendors_id',
        'garaging_site',
        'active_time',
        'service_category_id',
        'service_id',
        'provider_id',
        'driver_id',
        'service_category_ids',
        'approve_vendor_id',
        'reject_vendor_id',
        'password',
        'number',
        'year_of_make',
        'vehicle_type',
        'vin_number',
    ];

    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url', 'image_url', 'manage_document'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/vehicles/' . $this->getKey());
    }

    public function getManageDocumentAttribute()
    {
        return url('/admin/vehicles/' . $this->getKey() . '/vehicle-proof');
    }
    public function category()
    {
        return $this->belongsTo(VehicleCategory::class, 'category_id');
    }

    public function serviceCategory()
    {
        return $this->belongsTomany(ServiceCategory::class, 'service_categories');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }


    public function getImageUrlAttribute()
    {
        if (isset($this->getThumbs200ForCollection('image')[0]['url']))
            return $this->getThumbs200ForCollection('image')[0]['url'];
        else
            return '';
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->acceptsMimeTypes(['image/jpeg','image/png','image/gif','image/webp'])
            ->maxFilesize(5*1024*1024)
            ->maxNumberOfFiles(10);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->autoRegisterThumb200();

        $this->addMediaConversion('detail_hd')
            ->width(1000)
            ->height(500)
            ->performOnCollections('image');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }

    public function vehicleLocation()
    {
        return $this->hasOne(VehicleLocation::class);
    }
}
