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

class Vendor extends Model implements HasMedia, Auditable
{
    use AuditableTrait;
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;

    protected $fillable = [
        'name',
        'email',
        'number',
        'address',
        'status',
        'code',
        'agency',
        'contract_start_date',
        'contract_end_date',
        'admin_id',
        'city_id',
        'service_id',
        'price',
        'base_price',
        'country_code',
        'visit_price',
        'price_per_mile',
        'price_type',
        'admin_vendor_id',
        'vendor_type'
    ];

    protected $guarded = [
        'id',
        'created_by'
    ];

    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected static $price_type = [1 => 'Fixed', 2 => 'Time & Distance', 3 => 'Range wise'];

    protected $appends = ['resource_url', 'image_url', 'vendorpricing_url', 'image_urls', 'cancellation_policy'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/vendors/' . $this->getKey());
    }

    public function getCancellationPolicyAttribute()
    {
        return url('/admin/cancellation-policies/create?vendor_id=' . $this->getKey());
    }


    public function getVendorPricingUrlAttribute()
    {
        return url('/admin/vendors/' . $this->getKey() . '/vendor-pricings');
    }

    public function getImageUrlAttribute()
    {
        if (isset($this->getThumbs200ForCollection('image')[0]['url']))
            return $this->getThumbs200ForCollection('image')[0]['url'];
        else
            return '';
    }

    public function getImageUrlsAttribute()
    {
        $mediaItems = $this->getMedia('image');

        $mediaArray = [];

        foreach ($mediaItems as $media) {
            $mediaArray[] = [
                'url' => $media->getUrl(),
                'mime_type' => $media->mime_type
            ];
        }

        return $mediaArray;
    }

    public function registerMediaCollections(): void
    {
        // $this->addMediaCollection('image')->accepts('image/jpg', 'image/png');
        $this->addMediaCollection('image')
            ->acceptsMimeTypes(['image/jpeg','image/png','image/gif','image/webp'])
            ->maxFilesize(5*1024*1024)
            ->maxNumberOfFiles(100);
        // $this->addMediaCollection('document')->maxNumberOfFiles(100);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->autoRegisterThumb200();
        $this->addMediaConversion('detail_hd')
            ->width(1000)
            ->height(500)
            ->performOnCollections('image');
    }

    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function service()
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function cityId()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public static function getPriceTypes()
    {
        return self::$price_type;
    }

    public function vendorSetPricing()
    {
        return $this->hasMany(VendorSetPricing::class, 'vendor_id', 'id');
    }

    public function cities()
    {
        return $this->hasManyThrough(City::class, VendorSetPricing::class, 'vendor_id', 'id', 'id', 'city');
    }

    public function services()
    {
        return $this->hasManyThrough(Service::class, VendorSetPricing::class, 'vendor_id', 'id', 'id', 'service_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
