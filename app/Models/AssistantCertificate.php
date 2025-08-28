<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Brackets\Media\HasMedia\ProcessMediaTrait;
use Brackets\Media\HasMedia\AutoProcessMediaTrait;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Brackets\Media\HasMedia\HasMediaCollectionsTrait;
use Brackets\Media\HasMedia\HasMediaThumbsTrait;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;



class AssistantCertificate extends Model implements Auditable, HasMedia
{
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;
    use AuditableTrait;

    use SoftDeletes;

    protected $fillable = [
        'assistant_id',
        'name',
        'issue_date',
        'expiry_date',
        'created_by',
        'certificate_id'
    ];


    protected $dates = [
        'issue_date',
        'expiry_date',
        'deleted_at',
        'created_at',
        'updated_at',
    ];

    protected $appends = ['resource_url','image_urls'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/assistants/'.$this->assistant_id.'/assistant-certificates/'.$this->getKey());
    }

    // public function getImageUrlAttribute()
    // {
    //     if(isset($this->getThumbs200ForCollection('document')[0]['url']))
    //         return $this->getThumbs200ForCollection('document')[0]['url'];
    //     else
    //         return '';
    // }

    public function getImageUrlsAttribute()
    {
        // Get all media items in the 'documents' collection
        $mediaItems = $this->getMedia('document');

        // Prepare an array of URLs for images, PDFs, and DOCXs
        $urls = [];
        foreach ($mediaItems as $media) {
            $urls[] = [
                'url' => $media->getUrl(),
                'mime_type' => $media->mime_type,
            ];
        }

        return $urls;
    }

    public function registerMediaCollections() : void {
        // $this->addMediaCollection('document')->acceptsMimeTypes(['application/pdf','application/xlsv','application/docx','image/*',]);
        $this->addMediaCollection('document')->maxNumberOfFiles(100);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->autoRegisterThumb200();

        $this->addMediaConversion('detail_hd')
            ->width(1000)
            ->height(500)
            ->performOnCollections('document');
    }

    public function assistant(){
        return $this->belongsTo(Assistant::class,'assistant_id');
    }

    public function document()
    {
        return $this->belongsTo(DriverDocument::class,'certificate_id');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }

}
