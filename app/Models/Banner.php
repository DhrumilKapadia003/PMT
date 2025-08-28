<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//image
use Brackets\Media\HasMedia\ProcessMediaTrait;
use Brackets\Media\HasMedia\AutoProcessMediaTrait;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Brackets\Media\HasMedia\HasMediaCollectionsTrait;
use Brackets\Media\HasMedia\HasMediaThumbsTrait;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;
use Illuminate\Support\Facades\Auth;

class Banner extends Model implements Auditable, HasMedia
{
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;
    use AuditableTrait;


    protected $fillable = [
        'category_id',
        'title',
        'description',
        'status',

    ];


    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected $appends = ['resource_url', 'image_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/banners/' . $this->getKey());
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
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
