<?php

namespace App\Models;

//image
use Illuminate\Database\Eloquent\Model;
use Brackets\Media\HasMedia\ProcessMediaTrait;
use Brackets\Media\HasMedia\AutoProcessMediaTrait;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Brackets\Media\HasMedia\HasMediaCollectionsTrait;
use Brackets\Media\HasMedia\HasMediaThumbsTrait;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

/**
 * Service Model
 * 
 * Represents a service offered by the platform with pricing,
 * scheduling, and configuration options. Supports media handling
 * and audit logging for tracking changes.
 * 
 * @package App\Models
 * @author PMT Development Team
 * @version 1.0
 */
class Service extends Model implements HasMedia, Auditable
{
    use AuditableTrait;
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;

    protected $fillable = [
        'category_id',
        'service_name',
        'service_name_french',
        'service_name_spanish',
        'service_name_swati',
        'fixed_fare',
        'base_fare',
        'visit_fare',
        'price_per_hour',
        'price_per_km',
        'price_per_min',
        'user_cancellation_charge',
        'user_cancellation_time',
        'admin_commission',
        'surge_price',
        'start_time',
        'end_time',
        'surge_type',
        'surge_value',
        'amount_type',
        'night_surcharge',
        'night_surcharge_start',
        'night_surcharge_stop',
        'night_surchare_rate',
        'peektime_surcharge',
        'monday_start_time',
        'monday_stop_time',
        'monday_surcharge',
        'tuesday_start_time',
        'tuesday_stop_time',
        'tuesday_surcharge',
        'wednesday_start_time',
        'wednesday_stop_time',
        'wednesday_surcharge',
        'thursday_start_time',
        'thursday_stop_time',
        'thursday_surcharge',
        'friday_start_time',
        'friday_stop_time',
        'friday_surcharge',
        'saturday_start_time',
        'saturday_stop_time',
        'saturday_surcharge',
        'sunday_start_time',
        'sunday_stop_time',
        'sunday_surcharge',
        'status',
        'has_level',
        'Level_entry',
        'created_by',
        'verification_type',
        'otp',
        'driver_signature',
        'document_need_for',
        'document_name',
    ];


    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url', 'image_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/services/' . $this->getKey());
    }

    // public function getImageUrlAttribute()
    // {
    //     if(isset($this->getThumbs200ForCollection('image')[0]['url']))
    //         return $this->getThumbs200ForCollection('image')[0]['url'];
    //     else
    //         return '';
    // }

    public function getImageUrlAttribute()
    {
        $media = $this->getFirstMedia('image'); // Retrieve the first media for the 'image' collection

        if ($media) {
            return [
                'url' => $media->getUrl(), // Get the original image URL
                'mime_type' => $media->mime_type // Include the mime type
            ];
        }

        return [
            'url' => '',
            'mime_type' => ''
        ];
    }

    public function registerMediaCollections(): void
    {
        // $this->addMediaCollection('image')->accepts('image/jpg', 'image/png');
        $this->addMediaCollection('image')
            ->acceptsMimeTypes(['image/jpeg','image/png','image/gif','image/webp'])
            ->maxFilesize(5*1024*1024);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->autoRegisterThumb200();
        $this->addMediaConversion('detail_hd')
            ->width(1000)
            ->height(500)
            ->performOnCollections('image');

        $this->autoRegisterThumb200();
        $this->addMediaConversion('detail_hd')
            ->width(1000)
            ->height(500)
            ->performOnCollections('driver_image');
    }

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id');
    }

    public function categoryName()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_name');
    }

    public function vendorSetPricing()
    {
        return $this->hasMany(VendorSetPricing::class);
    }

    public function documents()
    {
        return $this->hasMany(ServiceDocuments::class, 'service_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
