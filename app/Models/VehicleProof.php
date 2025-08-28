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

class VehicleProof extends Model implements HasMedia,Auditable
{
    use AuditableTrait;
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;
    protected $table = 'vehicle_proof';

    protected $fillable = [
        'vehicle_id',
        'document_id',
        'expiry_date',
        'created_by',
        'issue_date',
        'status',

    ];


    protected $dates = [
        'expiry_date',
        'issue_date',
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        // return url('/admin/vehicle-proof/' . $this->getKey());
        return url('/admin/vehicles/'.$this->vehicle_id.'/vehicle-proof/'.$this->getKey());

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
        $mediaItems = $this->getMedia('image'); // Retrieve all media for the 'image' collection

        $mediaArray = [];

        foreach ($mediaItems as $media) {
            $mediaArray[] = [
                'url' => $media->getUrl(), // Get the original file URL
                'mime_type' => $media->mime_type // Include the mime type
            ];
        }

        return $mediaArray; // Return an array of media
    }


    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->acceptsMimeTypes(['image/jpeg','image/png','image/gif','image/webp'])
            ->maxFilesize(5*1024*1024)
            ->maxNumberOfFiles(100);
        ;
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

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class, 'vehicle_id');
    }

    public function document()
    {
        return $this->belongsTo(DriverDocument::class, 'document_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
