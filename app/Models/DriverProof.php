<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Brackets\Media\HasMedia\ProcessMediaTrait;
use Brackets\Media\HasMedia\AutoProcessMediaTrait;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Brackets\Media\HasMedia\HasMediaCollectionsTrait;
use Brackets\Media\HasMedia\HasMediaThumbsTrait;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class DriverProof extends Model implements HasMedia,Auditable
{
    use AuditableTrait;
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;

    protected $fillable = [
        'driver_id',
        'document_id',
        'expiry_date',
        'status',
        'created_by',
        'issue_date',
        'remark'
    ];

    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url','image_url','image_urls','formatted_expiry_date'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/drivers/'.$this->driver_id.'/driver-proofs/'.$this->getKey());
    }
    public function getFormattedExpiryDateAttribute()
    {
        return $this->expiry_date ? Carbon::parse($this->expiry_date)->format('n/j/Y, g:i:s A') : null;
    }
     //image
    public function getImageUrlAttribute()
    {
        if(isset($this->getThumbs200ForCollection('image')[0]['url']))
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


    public function registerMediaCollections() : void {
        $this->addMediaCollection('image')->maxNumberOfFiles(100);;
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

    public function driver()
    {
        return $this->belongsTo(Driver::class,'driver_id');
    }

    public function document()
    {
        return $this->belongsTo(DriverDocument::class,'document_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
    protected static function booted()
    {
        static::updated(function ($proof) {
            if ($proof->expiry_date > now()) {
                $driver = Driver::find($proof->driver_id);
                if (!$driver) return;

                $driver->general_status = 0;

                $expiredServices = array_filter(explode(',', $driver->expired_services));
                $activeServices = array_filter(explode(',', $driver->service_ids));

                // Get services that were expired due to this document
                $linkedServices = \DB::table('service_documents')
                    ->where('document_id', $proof->document_id)
                    ->pluck('service_id')
                    ->toArray();

                // **Filter services that were actually used by the driver before**
                $validServicesToRestore = array_intersect($linkedServices, $expiredServices);

                // Restore only valid services
                $updatedExpiredServices = array_diff($expiredServices, $validServicesToRestore);
                $newServices = array_unique(array_merge($activeServices, $validServicesToRestore));

                if (!empty($validServicesToRestore)) {
                    \Log::info("Driver ID: {$driver->id} - Restored services: " . implode(',', $validServicesToRestore));
                }

                $driver->service_ids = implode(',', array_filter($newServices));
                $driver->expired_services = implode(',', array_filter($updatedExpiredServices));
                $driver->save();
            }
        });
    }

}

