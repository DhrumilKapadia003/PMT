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

class ServiceCategory extends Model implements HasMedia, Auditable
{
    use AuditableTrait;
    //image
    use ProcessMediaTrait;
    use AutoProcessMediaTrait;
    use HasMediaCollectionsTrait;
    use HasMediaThumbsTrait;
    protected $fillable = [
        'service_category_id',
        'category_name',
        'category_name_french',
        'category_name_spanish',
        'category_name_swati',
        'category_type',
        'level_type',
        'level_amount',
        'priority',
        'status',
        'created_by'
    ];


    protected $dates = [
        'created_at',
        'updated_at',

    ];

    protected static $categorytypes = ["1" => "yes", "0" => "No"];

    protected $appends = ['resource_url', 'image_url', 'status_url'];

    /* ************************ ACCESSOR ************************* */

    public function getResourceUrlAttribute()
    {
        return url('/admin/service-categories/' . $this->getKey());
    }

    public function getStatusURlAttribute()
    {
        return url('/admin/service-categories/' . $this->getKey());
    }

    public static function getcategorytype()
    {
        return self::$categorytypes;
    }

    public function getImageUrlAttribute()
    {
        if (isset($this->getThumbs200ForCollection('category_image')[0]['url']))
            return $this->getThumbs200ForCollection('category_image')[0]['url'];
        else
            return '';
    }

    public function registerMediaCollections(): void
    {
        // $this->addMediaCollection('image')->accepts('image/jpg', 'image/png');
        $this->addMediaCollection('category_image')
            ->acceptsMimeTypes(['image/jpeg','image/png','image/gif','image/webp'])
            ->maxFilesize(5*1024*1024);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->autoRegisterThumb200();
        $this->addMediaConversion('detail_hd')
            ->width(1000)
            ->height(500)
            ->performOnCollections('category_image');
    }

    public function transformAudit(array $data): array
    {
        if (auth()->guard('admin')->check()) {
            $data['user_id'] = auth()->guard('admin')->user()->id;
        }

        return $data;
    }
}
