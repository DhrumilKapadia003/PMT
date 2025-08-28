<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Brackets\Media\HasMedia\HasMediaCollectionsTrait;
use Illuminate\Support\Arr;
use Brackets\Media\HasMedia\HasMediaThumbsTrait;
// use Illuminate\Database\Eloquent\Model;
// use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
// use Spatie\MediaLibrary\MediaCollections\Models\Media;

class PluggableJob extends Model implements HasMedia
{
    use InteractsWithMedia;

    protected $fillable = [
        'customer_id',
        'pickup_address',
        'drop_address',
        'notes',
        'qr_code',
        'pickup_lat',
        'pickup_lon',
        'drop_lat',
        'drop_lon',
        'qr_svg_path',
        'driver_id',
        'created_by',
        'status',
        'total_distance',

    ];


    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url', 'pluggable_signature_driver_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/pluggable-jobs/' . $this->getKey());
    }

    public function customerId()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function scanPluggableJob()
    {
        return $this->hasOne(ScanPluggableJob::class, 'job_id', 'id');
    }

    public function parent()
    {
        return $this->belongsTo(PluggableJob::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(PluggableJob::class, 'parent_id');
    }

    public function getPluggableSignatureDriverUrlAttribute()
    {
        $media = $this->getMedia('pluggable_signature_image_driver')->first();

        if ($media) {
            return $media->getUrl('detail_hd');
        }

        return '';
    }

    public function registerMediaConversions(Media $media = null): void
    {


        $this->addMediaConversion('detail_hd')
            ->width(1000)
            ->height(500)
            ->performOnCollections('pluggable_signature_image_driver');
    }
}
